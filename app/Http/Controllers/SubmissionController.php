<?php

namespace App\Http\Controllers;

use App\Models\Agency;
use App\Models\Brand;
use App\Models\BusinessUnit;
use App\Models\Campaign;
use App\Models\Influencer;
use App\Models\InfluencerRate;
use App\Services\CampaignDataImporter;
use App\Services\EngagementWriter;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

/**
 * One form covering every field the dashboard displays for an engagement:
 * the five dimensions, the rate, the overview, its content pieces and their
 * performance metrics, plus the influencer's social accounts.
 *
 * Dimensions are typed as names, not ids — an agency can introduce a brand or
 * campaign that does not exist yet without waiting for an admin to create it.
 */
class SubmissionController extends Controller
{
    public function __construct(private EngagementWriter $writer) {}

    public function create(Request $request)
    {
        return view('submissions.create', $this->formData() + [
            'rate' => null,
            'prefill' => [
                'campaign' => Campaign::find($request->query('campaign'))?->name,
                'influencer' => Influencer::find($request->query('influencer'))?->name,
                'brand' => Brand::find($request->query('brand'))?->name,
            ],
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);

        $rate = DB::transaction(fn () => $this->writer->save($data, null, true));

        return redirect()->route('influencer-rates.show', $rate)
            ->with('success', 'Campaign data saved successfully.');
    }

    public function edit(InfluencerRate $influencerRate)
    {
        $this->authoriseRate($influencerRate);

        $influencerRate->load(['businessUnit', 'brand', 'agency', 'campaign', 'influencer', 'deliverables', 'influencer.socialAccounts']);

        return view('submissions.create', $this->formData() + [
            'rate' => $influencerRate,
            'prefill' => [],
        ]);
    }

    public function update(Request $request, InfluencerRate $influencerRate)
    {
        $this->authoriseRate($influencerRate);

        $data = $this->validated($request);

        DB::transaction(fn () => $this->writer->save($data, $influencerRate, true));

        return redirect()->route('influencer-rates.show', $influencerRate)
            ->with('success', 'Campaign data updated successfully.');
    }

    /**
     * @return array<string, mixed>
     */
    private function formData(): array
    {
        return [
            'businessUnits' => BusinessUnit::orderBy('name')->pluck('name'),
            'brands' => Brand::orderBy('name')->pluck('name'),
            'agencies' => Agency::orderBy('name')->pluck('name'),
            'campaigns' => Campaign::orderBy('name')->pluck('name'),
            'influencers' => Influencer::orderBy('name')->pluck('name'),
            'platforms' => CampaignDataImporter::PLATFORMS,
            'statuses' => CampaignDataImporter::STATUSES,
            'lockedAgency' => $this->lockedAgencyName(),
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function validated(Request $request): array
    {
        $request->merge([
            // Fields listed second are pre-filled defaults (or selects with no empty
            // option), so on their own they do not make a row "filled in".
            'deliverables' => $this->stripBlankRows($request->input('deliverables', []), ['id', 'status', 'type']),
            'social_accounts' => $this->stripBlankRows($request->input('social_accounts', []), ['platform']),
        ]);

        if ($locked = $this->lockedAgencyName()) {
            $request->merge(['agency' => $locked]);
        }

        $data = $request->validate([
            'business_unit' => ['required', 'string', 'max:255'],
            'brand' => ['required', 'string', 'max:255'],
            'agency' => ['required', 'string', 'max:255'],
            'campaign' => ['required', 'string', 'max:255'],
            'influencer' => ['required', 'string', 'max:255'],
            'total_amount' => ['required', 'numeric', 'min:0'],
            'content_overview' => ['required', 'string', 'max:2000'],

            'deliverables' => ['array'],
            'deliverables.*.id' => ['nullable', 'integer'],
            'deliverables.*.title' => ['required', 'string', 'max:255'],
            'deliverables.*.type' => ['required', 'string', 'max:100'],
            'deliverables.*.platform' => ['nullable', 'in:'.implode(',', CampaignDataImporter::PLATFORMS)],
            'deliverables.*.status' => ['required', 'in:'.implode(',', CampaignDataImporter::STATUSES)],
            'deliverables.*.due_date' => ['nullable', 'date'],
            'deliverables.*.published_at' => ['nullable', 'date'],
            'deliverables.*.content_url' => ['nullable', 'url', 'max:2048'],
            'deliverables.*.views' => ['nullable', 'integer', 'min:0'],
            'deliverables.*.reach' => ['nullable', 'integer', 'min:0'],
            'deliverables.*.likes' => ['nullable', 'integer', 'min:0'],
            'deliverables.*.comments' => ['nullable', 'integer', 'min:0'],
            'deliverables.*.shares' => ['nullable', 'integer', 'min:0'],
            'deliverables.*.notes' => ['nullable', 'string', 'max:1000'],

            'social_accounts' => ['array'],
            'social_accounts.*.platform' => ['required', 'in:'.implode(',', CampaignDataImporter::PLATFORMS)],
            'social_accounts.*.handle' => ['required', 'string', 'max:255'],
            'social_accounts.*.url' => ['nullable', 'url', 'max:2048'],
            'social_accounts.*.followers' => ['nullable', 'integer', 'min:0'],
            'social_accounts.*.engagement_rate' => ['nullable', 'numeric', 'min:0', 'max:100'],
        ], [
            'deliverables.*.title.required' => 'Every content piece needs a title.',
            'deliverables.*.type.required' => 'Every content piece needs a type (reel, static, story…).',
            'social_accounts.*.handle.required' => 'Every social account needs a handle.',
        ]);

        $data['deliverables'] ??= [];
        $data['social_accounts'] ??= [];

        return $data;
    }

    /**
     * Repeatable rows arrive with empty inputs when a user adds a row and leaves it alone.
     *
     * @param  array<int, array<string, mixed>>  $rows
     * @param  list<string>  $ignore  fields that do not count as content on their own
     * @return array<int, array<string, mixed>>
     */
    private function stripBlankRows(array $rows, array $ignore): array
    {
        return array_values(array_filter($rows, function ($row) use ($ignore) {
            if (! is_array($row)) {
                return false;
            }

            foreach ($row as $key => $value) {
                if (in_array($key, $ignore, true)) {
                    continue;
                }

                if (is_string($value) ? trim($value) !== '' : $value !== null) {
                    return true;
                }
            }

            return false;
        }));
    }

    private function lockedAgencyName(): ?string
    {
        $user = Auth::user();

        return $user && $user->isAgency() ? $user->agency?->name : null;
    }

    private function authoriseRate(InfluencerRate $rate): void
    {
        abort_unless(Auth::user()->canManageRate($rate), 403);
    }
}
