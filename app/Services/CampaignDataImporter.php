<?php

namespace App\Services;

use App\Models\Agency;
use App\Models\Brand;
use App\Models\BusinessUnit;
use App\Models\Campaign;
use App\Models\ImportBatch;
use App\Models\Influencer;
use App\Models\InfluencerRate;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

/**
 * Turns an uploaded CSV/Excel sheet into the same payloads the manual form
 * produces, then hands them to {@see EngagementWriter}.
 *
 * Nothing is written until commit(): preview() is a dry run.
 */
class CampaignDataImporter
{
    public const PLATFORMS = ['facebook', 'instagram', 'tiktok', 'youtube'];

    public const STATUSES = ['pending', 'in_progress', 'submitted', 'published', 'rejected'];

    /** Canonical field => accepted header spellings (normalised, lowercase, alnum only). */
    private const CAMPAIGN_ALIASES = [
        'business_unit' => ['businessunit', 'bu', 'buname', 'business'],
        'brand' => ['brand', 'brandname'],
        'agency' => ['agency', 'agencyname', 'vendor', 'partner'],
        'campaign' => ['campaign', 'campaignname', 'campaigntitle'],
        'influencer' => ['influencer', 'influencername', 'creator', 'talent', 'kol'],
        'total_amount' => ['rate', 'totalamount', 'amount', 'budget', 'fee', 'totalrate', 'influencerrate', 'cost'],
        'content_overview' => ['contentoverview', 'overview', 'scope', 'deliverablesummary', 'summary', 'contentquantity'],
        'content_no' => ['content', 'contentno', 'contentnumber', 'contenttitle', 'title', 'no', 'deliverable'],
        'content_type' => ['contenttype', 'type', 'format'],
        'publication_month' => ['month', 'publicationmonth', 'publishmonth', 'monthofpublication'],
        'year' => ['year', 'publicationyear'],
        'published_at' => ['publishedat', 'publisheddate', 'publishdate', 'postdate', 'datepublished', 'livedate'],
        'due_date' => ['duedate', 'deadline', 'dueby'],
        'status' => ['status', 'contentstatus'],
        'platform' => ['platform', 'channel', 'socialplatform', 'media'],
        'content_url' => ['url', 'link', 'contenturl', 'posturl', 'postlink', 'contentlink'],
        'views' => ['views', 'videoviews', 'plays', 'viewcount'],
        'reach' => ['reach', 'impressions'],
        'likes' => ['likes', 'reactions', 'likecount'],
        'comments' => ['comments', 'commentcount'],
        'shares' => ['shares', 'sharecount'],
        'notes' => ['notes', 'remarks', 'note'],
    ];

    private const SOCIAL_ALIASES = [
        'influencer' => ['influencer', 'influencername', 'creator', 'talent', 'kol'],
        'platform' => ['platform', 'channel', 'socialplatform'],
        'handle' => ['handle', 'username', 'profile', 'accounthandle', 'id'],
        'url' => ['url', 'link', 'profileurl', 'profilelink'],
        'followers' => ['followers', 'followercount', 'audience', 'subscribers'],
        'engagement_rate' => ['engagementrate', 'er', 'engagement'],
    ];

    public function __construct(private SpreadsheetReader $reader, private EngagementWriter $writer) {}

    /**
     * Columns the template ships with, in order.
     *
     * @return list<string>
     */
    public static function templateColumns(string $type): array
    {
        return $type === ImportBatch::TYPE_SOCIAL_ACCOUNTS
            ? ['influencer', 'platform', 'handle', 'url', 'followers', 'engagement_rate']
            : [
                'business_unit', 'brand', 'agency', 'campaign', 'influencer',
                'rate', 'content_overview',
                'content_no', 'content_type', 'publication_month', 'year', 'status',
                'due_date', 'published_at', 'platform', 'content_url',
                'views', 'reach', 'likes', 'comments', 'shares', 'notes',
            ];
    }

    /**
     * Dry run: parse, validate, and report what a commit would do.
     *
     * @param  string|null  $lockAgency  agency name an agency user is pinned to
     * @return array<string, mixed>
     */
    public function preview(string $path, string $extension, string $type, ?string $lockAgency = null): array
    {
        $parsed = $this->reader->read($path, $extension);
        $aliases = $type === ImportBatch::TYPE_SOCIAL_ACCOUNTS ? self::SOCIAL_ALIASES : self::CAMPAIGN_ALIASES;

        $map = $this->mapHeaders($parsed['headers'], $aliases);

        return $type === ImportBatch::TYPE_SOCIAL_ACCOUNTS
            ? $this->previewSocialAccounts($parsed, $map)
            : $this->previewCampaignData($parsed, $map, $lockAgency);
    }

    /**
     * @param  array{headers: list<string>, rows: list<array{line: int, values: array}>}  $parsed
     * @param  array<string, string>  $map  canonical field => actual header
     * @return array<string, mixed>
     */
    private function previewCampaignData(array $parsed, array $map, ?string $lockAgency): array
    {
        $required = ['business_unit', 'brand', 'agency', 'campaign', 'influencer'];
        $missingColumns = array_values(array_diff($required, array_keys($map)));

        // Wide exports keep a column block per platform (fb_views, ig_content_link, …).
        $platformGroups = $this->mapPlatformGroups($parsed['headers']);

        $engagements = [];
        $errors = [];
        $warnings = [];
        $deliverableCount = 0;
        $contentIndex = [];

        // Merged identity cells arrive blank on continuation rows — carry the last value down.
        $carry = [];

        foreach ($parsed['rows'] as $row) {
            $line = $row['line'];
            $get = fn (string $field) => isset($map[$field])
                ? $this->clean($row['values'][$map[$field]] ?? null)
                : null;

            // A cell reading "link" usually carries the real URL as an Excel hyperlink.
            $link = fn (string $header) => $this->clean($row['links'][$header] ?? null);

            // Errors skip the row; notices are recoverable — the value is dropped and
            // everything else on the row still imports.
            $messages = [];
            $notices = [];

            $names = [];
            foreach ($required as $field) {
                $value = $get($field);

                if ($field === 'agency' && $lockAgency) {
                    if ($value && mb_strtolower(trim($value)) !== mb_strtolower($lockAgency)) {
                        $messages[] = "Agency \"{$value}\" is not yours; rows must be for {$lockAgency}.";
                    }
                    $value = $lockAgency;
                }

                $value = filled($value) ? trim((string) $value) : ($carry[$field] ?? null);

                if (blank($value)) {
                    $messages[] = ucfirst(str_replace('_', ' ', $field)).' is required.';
                } else {
                    $names[$field] = $carry[$field] = $value;
                }
            }

            $amount = $this->number($get('total_amount'));
            if ($get('total_amount') !== null && $amount === null) {
                $messages[] = 'Rate "'.$get('total_amount').'" is not a number.';
            }

            $platform = $this->platform($get('platform'));
            if ($get('platform') !== null && $platform === null) {
                $notices[] = 'Platform "'.$get('platform').'" is not supported ('.implode(', ', self::PLATFORMS).') — imported without a platform.';
            }

            $status = $this->status($get('status'));
            if ($get('status') !== null && $status === null) {
                $notices[] = 'Status "'.$get('status').'" is not recognised — defaulted.';
            }

            $url = (isset($map['content_url']) ? $link($map['content_url']) : null) ?? $get('content_url');
            if ($url && ! filter_var($url, FILTER_VALIDATE_URL)) {
                $notices[] = 'Content URL "'.$url.'" is not a valid link — imported without it.';
                $url = null;
            }

            $metrics = $this->metrics(fn ($field) => $get($field), $notices);

            if ($messages) {
                $errors[] = ['line' => $line, 'messages' => $messages];

                continue;
            }

            $key = mb_strtolower(implode('|', [
                $names['business_unit'], $names['brand'], $names['agency'],
                $names['campaign'], $names['influencer'],
            ]));

            $engagements[$key] ??= $names + [
                'total_amount' => null,
                'content_overview' => null,
                'deliverables' => [],
                'lines' => [],
            ];

            $engagements[$key]['lines'][] = $line;
            $engagements[$key]['total_amount'] ??= $amount;
            $engagements[$key]['content_overview'] ??= $get('content_overview');
            $contentIndex[$key] = ($contentIndex[$key] ?? 0) + 1;

            // One deliverable per platform block that carries data, otherwise the flat row.
            $rowDeliverables = $this->wideDeliverables($row, $platformGroups, $get, $status, $contentIndex[$key], $notices)
                ?: array_filter([$this->buildDeliverable($get, $platform, $status, $metrics, $contentIndex[$key], $url)]);

            foreach ($rowDeliverables as $deliverable) {
                $engagements[$key]['deliverables'][] = $deliverable;
                $deliverableCount++;
            }

            if ($notices) {
                $warnings[] = ['line' => $line, 'messages' => $notices];
            }
        }

        return [
            'type' => ImportBatch::TYPE_CAMPAIGN_DATA,
            'headers' => $parsed['headers'],
            'mapped' => $map,
            'unmapped_headers' => array_values(array_diff(
                $parsed['headers'],
                array_values($map),
                collect($platformGroups)->flatMap(fn ($fields) => array_values($fields))->all(),
            )),
            'missing_columns' => $missingColumns,
            'row_count' => count($parsed['rows']),
            'error_count' => count($errors),
            'errors' => array_slice($errors, 0, 100),
            'warning_count' => count($warnings),
            'warnings' => array_slice($warnings, 0, 100),
            'engagements' => array_values($engagements),
            'stats' => [
                'engagements' => count($engagements),
                'deliverables' => $deliverableCount,
            ] + $this->newDimensionCounts($engagements),
        ];
    }

    /**
     * Finds per-platform column blocks such as fb_content_link / ig_views / tt_likes.
     *
     * @param  list<string>  $headers
     * @return array<string, array<string, string>> platform => field => header
     */
    private function mapPlatformGroups(array $headers): array
    {
        $prefixes = [
            'facebook' => ['fb', 'facebook'],
            'instagram' => ['ig', 'insta', 'instagram'],
            'tiktok' => ['tt', 'tiktok'],
            'youtube' => ['yt', 'youtube'],
        ];

        $suffixes = [
            'content_url' => ['contentlink', 'link', 'url', 'posturl', 'postlink', 'contenturl'],
            'views' => ['views', 'view', 'plays'],
            'reach' => ['reach', 'impressions'],
            'likes' => ['likes', 'reactions'],
            'comments' => ['comments'],
            'shares' => ['shares'],
        ];

        $groups = [];

        foreach ($prefixes as $platform => $aliases) {
            foreach ($aliases as $prefix) {
                foreach ($suffixes as $field => $endings) {
                    foreach ($endings as $ending) {
                        $header = $prefix.$ending;

                        if (in_array($header, $headers, true) && ! isset($groups[$platform][$field])) {
                            $groups[$platform][$field] = $header;
                        }
                    }
                }
            }
        }

        // A lone "fb_link" column is a real block; a stray match with no URL and no
        // metrics is not worth treating as one.
        return array_filter($groups, fn ($fields) => count($fields) > 0);
    }

    /**
     * @param  array{line: int, values: array<string, string|null>, links: array<string, string>}  $row
     * @param  array<string, array<string, string>>  $groups
     * @param  callable(string): (string|null)  $get  row-level fields (type, month, notes…)
     * @param  list<string>  $messages
     * @return list<array<string, mixed>>
     */
    private function wideDeliverables(array $row, array $groups, callable $get, ?string $status, int $index, array &$messages): array
    {
        $deliverables = [];

        foreach ($groups as $platform => $fields) {
            $cells = [];
            foreach ($fields as $field => $header) {
                $cells[$field] = $this->clean($row['values'][$header] ?? null);
            }

            if (isset($fields['content_url'])) {
                $cells['content_url'] = $this->clean($row['links'][$fields['content_url']] ?? null) ?? $cells['content_url'];
            }

            if (collect($cells)->filter(fn ($value) => filled($value))->isEmpty()) {
                continue; // this influencer did not post on this platform
            }

            $url = $cells['content_url'] ?? null;
            if ($url && ! filter_var($url, FILTER_VALIDATE_URL)) {
                $messages[] = ucfirst($platform).' link "'.$url.'" is not a valid link — imported without it.';
                $url = null;
            }

            $metrics = $this->metrics(fn ($field) => $cells[$field] ?? null, $messages, ucfirst($platform).' ');

            $deliverables[] = $this->buildDeliverable($get, $platform, $status, $metrics, $index, $url);
        }

        return array_values(array_filter($deliverables));
    }

    /**
     * @param  callable(string): (string|null)  $get
     * @param  list<string>  $messages
     * @return array<string, int|null>
     */
    private function metrics(callable $get, array &$messages, string $prefix = ''): array
    {
        $metrics = [];

        foreach (['views', 'reach', 'likes', 'comments', 'shares'] as $metric) {
            $raw = $get($metric);
            $value = $this->number($raw);

            if ($raw !== null && $value === null) {
                $messages[] = $prefix.ucfirst($metric).' "'.$raw.'" is not a number.';
            }

            $metrics[$metric] = $value === null ? null : (int) round($value);
        }

        return $metrics;
    }

    /**
     * Placeholders agencies type into cells they have no data for.
     */
    private function clean(mixed $value): ?string
    {
        if ($value === null) {
            return null;
        }

        $value = trim((string) $value);

        return in_array(mb_strtolower($value), ['', 'n/a', 'na', 'n.a.', '-', '--', 'none', 'nil', 'tbd', 'null'], true)
            ? null
            : $value;
    }

    /**
     * @param  callable(string): (string|null)  $get
     * @param  array<string, int|null>  $metrics
     * @param  string|null  $url  already resolved by the caller (hyperlink, cell value, or dropped)
     * @return array<string, mixed>|null
     */
    private function buildDeliverable(callable $get, ?string $platform, ?string $status, array $metrics, int $index, ?string $url = null): ?array
    {
        $hasContent = $get('content_no') || $get('content_type') || $url
            || $platform || collect($metrics)->filter(fn ($v) => $v !== null)->isNotEmpty();

        if (! $hasContent) {
            return null;
        }

        $title = trim((string) ($get('content_no') ?: 'Content '.$index));

        if ($platform) {
            $title .= ' — '.ucfirst($platform);
        }

        $month = $get('publication_month');
        $publishedAt = $this->date($get('published_at')) ?? $this->month($month, $get('year'));

        $notes = collect([
            $get('notes'),
            $month && ! $publishedAt ? 'Publication: '.$month : null,
        ])->filter()->implode(' | ');

        return [
            'title' => $title,
            'type' => $get('content_type') ?: 'content',
            'platform' => $platform,
            'status' => $status ?: ($url ? 'published' : 'pending'),
            'due_date' => $this->date($get('due_date'))?->toDateString(),
            'published_at' => $publishedAt?->toDateTimeString(),
            'content_url' => $url,
            'notes' => $notes ?: null,
        ] + $metrics;
    }

    /**
     * @param  array{headers: list<string>, rows: list<array{line: int, values: array}>}  $parsed
     * @param  array<string, string>  $map
     * @return array<string, mixed>
     */
    private function previewSocialAccounts(array $parsed, array $map): array
    {
        $missingColumns = array_values(array_diff(['influencer', 'platform', 'handle'], array_keys($map)));

        $accounts = [];
        $errors = [];

        foreach ($parsed['rows'] as $row) {
            $get = fn (string $field) => isset($map[$field])
                ? $this->clean($row['values'][$map[$field]] ?? null)
                : null;

            $messages = [];
            $influencer = $get('influencer');
            $platform = $this->platform($get('platform'));
            $handle = $get('handle');

            if (blank($influencer)) {
                $messages[] = 'Influencer is required.';
            }

            if (blank($get('platform'))) {
                $messages[] = 'Platform is required.';
            } elseif (! $platform) {
                $messages[] = 'Platform "'.$get('platform').'" must be one of: '.implode(', ', self::PLATFORMS).'.';
            }

            if (blank($handle)) {
                $messages[] = 'Handle is required.';
            }

            $followers = $this->number($get('followers'));
            if ($get('followers') !== null && $followers === null) {
                $messages[] = 'Followers "'.$get('followers').'" is not a number.';
            }

            $engagementRate = $this->number(str_replace('%', '', (string) $get('engagement_rate')) ?: null);

            if ($get('url') && ! filter_var($get('url'), FILTER_VALIDATE_URL)) {
                $messages[] = 'URL "'.$get('url').'" is not a valid link.';
            }

            if ($messages) {
                $errors[] = ['line' => $row['line'], 'messages' => $messages];

                continue;
            }

            $accounts[] = [
                'influencer' => trim((string) $influencer),
                'platform' => $platform,
                'handle' => trim((string) $handle),
                'url' => $get('url'),
                'followers' => $followers === null ? null : (int) round($followers),
                'engagement_rate' => $engagementRate,
                'line' => $row['line'],
            ];
        }

        return [
            'type' => ImportBatch::TYPE_SOCIAL_ACCOUNTS,
            'headers' => $parsed['headers'],
            'mapped' => $map,
            'unmapped_headers' => array_values(array_diff($parsed['headers'], array_values($map))),
            'missing_columns' => $missingColumns,
            'row_count' => count($parsed['rows']),
            'error_count' => count($errors),
            'errors' => array_slice($errors, 0, 100),
            'warning_count' => 0,
            'warnings' => [],
            'accounts' => $accounts,
            'stats' => [
                'accounts' => count($accounts),
                'influencers' => count(array_unique(array_column($accounts, 'influencer'))),
            ],
        ];
    }

    /**
     * Writes a previously previewed payload. Everything happens in one transaction.
     *
     * @param  array<string, mixed>  $preview
     * @return array<string, int>
     */
    public function commit(array $preview): array
    {
        return DB::transaction(function () use ($preview) {
            if ($preview['type'] === ImportBatch::TYPE_SOCIAL_ACCOUNTS) {
                foreach ($preview['accounts'] as $account) {
                    $influencer = $this->writer->resolve(Influencer::class, $account['influencer']);

                    $influencer->socialAccounts()->updateOrCreate(
                        ['platform' => $account['platform'], 'handle' => $account['handle']],
                        array_filter([
                            'url' => $account['url'],
                            'followers' => $account['followers'],
                            'engagement_rate' => $account['engagement_rate'],
                        ], fn ($value) => $value !== null)
                    );
                }

                return ['accounts' => count($preview['accounts'])];
            }

            $deliverables = 0;

            foreach ($preview['engagements'] as $engagement) {
                $this->writer->save($engagement);
                $deliverables += count($engagement['deliverables']);
            }

            return [
                'engagements' => count($preview['engagements']),
                'deliverables' => $deliverables,
            ];
        });
    }

    /**
     * @param  list<string>  $headers
     * @param  array<string, list<string>>  $aliases
     * @return array<string, string>
     */
    private function mapHeaders(array $headers, array $aliases): array
    {
        $map = [];

        foreach ($aliases as $field => $accepted) {
            // Exact alias match first, then the canonical name itself.
            foreach (array_merge([SpreadsheetReader::normaliseHeader($field)], $accepted) as $candidate) {
                if (in_array($candidate, $headers, true) && ! in_array($candidate, $map, true)) {
                    $map[$field] = $candidate;

                    continue 2;
                }
            }
        }

        return $map;
    }

    /**
     * @param  array<string, array<string, mixed>>  $engagements
     * @return array<string, int>
     */
    private function newDimensionCounts(array $engagements): array
    {
        $collect = fn (string $field) => collect($engagements)->pluck($field)
            ->filter()->map(fn ($name) => mb_strtolower($name))->unique();

        $countNew = function (string $model, string $field) use ($collect) {
            $names = $collect($field);

            if ($names->isEmpty()) {
                return 0;
            }

            $existing = $model::query()
                ->get(['name'])
                ->map(fn ($row) => mb_strtolower($row->name));

            return $names->diff($existing)->count();
        };

        return [
            'new_business_units' => $countNew(BusinessUnit::class, 'business_unit'),
            'new_brands' => $countNew(Brand::class, 'brand'),
            'new_agencies' => $countNew(Agency::class, 'agency'),
            'new_campaigns' => $countNew(Campaign::class, 'campaign'),
            'new_influencers' => $countNew(Influencer::class, 'influencer'),
            'existing_engagements' => $this->countExistingEngagements($engagements),
        ];
    }

    /**
     * @param  array<string, array<string, mixed>>  $engagements
     */
    private function countExistingEngagements(array $engagements): int
    {
        $existing = InfluencerRate::with(['businessUnit', 'brand', 'agency', 'campaign', 'influencer'])
            ->get()
            ->map(fn ($rate) => mb_strtolower(implode('|', [
                $rate->businessUnit?->name, $rate->brand?->name, $rate->agency?->name,
                $rate->campaign?->name, $rate->influencer?->name,
            ])))
            ->flip();

        return collect($engagements)
            ->filter(fn ($e) => $existing->has(mb_strtolower(implode('|', [
                $e['business_unit'], $e['brand'], $e['agency'], $e['campaign'], $e['influencer'],
            ]))))
            ->count();
    }

    /** "1,25,000", "৳55 556.00", "12.4K" => float */
    private function number(mixed $value): ?float
    {
        if ($value === null || $value === '') {
            return null;
        }

        if (is_numeric($value)) {
            return (float) $value;
        }

        $clean = preg_replace('/[^0-9.\-kmKM]/', '', (string) $value) ?? '';
        $multiplier = 1;

        if (preg_match('/([kmKM])$/', $clean, $matches)) {
            $multiplier = strtolower($matches[1]) === 'k' ? 1_000 : 1_000_000;
            $clean = substr($clean, 0, -1);
        }

        if ($clean === '' || ! is_numeric($clean)) {
            return null;
        }

        return (float) $clean * $multiplier;
    }

    private function platform(mixed $value): ?string
    {
        $value = mb_strtolower(trim((string) $value));

        return match (true) {
            $value === '' => null,
            in_array($value, ['fb', 'facebook', 'meta'], true) => 'facebook',
            in_array($value, ['ig', 'insta', 'instagram'], true) => 'instagram',
            in_array($value, ['tiktok', 'tik tok', 'tt'], true) => 'tiktok',
            in_array($value, ['yt', 'youtube', 'youtube shorts'], true) => 'youtube',
            default => null,
        };
    }

    private function status(mixed $value): ?string
    {
        $value = str_replace([' ', '-'], '_', mb_strtolower(trim((string) $value)));

        if ($value === '') {
            return null;
        }

        return match ($value) {
            'live', 'posted', 'done', 'complete', 'completed' => 'published',
            'draft', 'not_started', 'todo' => 'pending',
            'ongoing', 'wip' => 'in_progress',
            default => in_array($value, self::STATUSES, true) ? $value : null,
        };
    }

    private function date(mixed $value): ?Carbon
    {
        if (blank($value)) {
            return null;
        }

        try {
            return Carbon::parse((string) $value);
        } catch (\Throwable) {
            return null;
        }
    }

    /** "March" + optional year column => 1 March that year. */
    private function month(mixed $month, mixed $year): ?Carbon
    {
        if (blank($month) || blank($year)) {
            return null;
        }

        try {
            return Carbon::createFromFormat('F Y', ucfirst(trim((string) $month)).' '.trim((string) $year))->startOfMonth();
        } catch (\Throwable) {
            return null;
        }
    }
}
