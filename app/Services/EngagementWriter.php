<?php

namespace App\Services;

use App\Models\Agency;
use App\Models\Brand;
use App\Models\BusinessUnit;
use App\Models\Campaign;
use App\Models\Deliverable;
use App\Models\Influencer;
use App\Models\InfluencerRate;
use App\Models\SocialAccount;
use Illuminate\Database\Eloquent\Model;

/**
 * Single write path for engagement data, shared by the manual form and the
 * spreadsheet importer so both accept exactly the same fields.
 *
 * Payload shape:
 *   business_unit, brand, agency, campaign, influencer  (names; created if new)
 *   total_amount, content_overview
 *   deliverables[]      => title, type, platform, status, due_date, published_at,
 *                          content_url, views, reach, likes, comments, shares, notes
 *                          (plus optional `id` when editing through the form)
 *   social_accounts[]   => platform, handle, url, followers, engagement_rate
 */
class EngagementWriter
{
    /**
     * @param  array<string, mixed>  $payload
     * @param  bool  $syncDeliverables  true = the payload is the full picture, drop
     *                                  deliverables it no longer contains (form edit).
     *                                  false = merge into what is already there (import).
     */
    public function save(array $payload, ?InfluencerRate $rate = null, bool $syncDeliverables = false): InfluencerRate
    {
        $businessUnit = $this->resolve(BusinessUnit::class, $payload['business_unit']);
        $brand = $this->resolve(Brand::class, $payload['brand']);
        $agency = $this->resolve(Agency::class, $payload['agency']);
        $campaign = $this->resolve(Campaign::class, $payload['campaign']);
        $influencer = $this->resolve(Influencer::class, $payload['influencer']);

        $businessUnit->brands()->syncWithoutDetaching([$brand->id]);
        $brand->agencies()->syncWithoutDetaching([$agency->id]);

        $attributes = [
            'business_unit_id' => $businessUnit->id,
            'brand_id' => $brand->id,
            'agency_id' => $agency->id,
            'influencer_id' => $influencer->id,
            'campaign_id' => $campaign->id,
        ];

        $values = array_filter([
            'total_amount' => $payload['total_amount'] ?? null,
            'content_overview' => $payload['content_overview'] ?? null,
        ], fn ($value) => $value !== null);

        if ($rate) {
            $rate->fill($attributes + $values)->save();
        } else {
            $rate = InfluencerRate::updateOrCreate($attributes, $values + [
                'total_amount' => $payload['total_amount'] ?? 0,
                'content_overview' => $payload['content_overview'] ?? '',
            ]);
        }

        $this->writeDeliverables($rate, $payload['deliverables'] ?? [], $syncDeliverables);
        $this->writeSocialAccounts($influencer, $payload['social_accounts'] ?? []);

        return $rate;
    }

    /**
     * @param  array<int, array<string, mixed>>  $deliverables
     */
    private function writeDeliverables(InfluencerRate $rate, array $deliverables, bool $sync): void
    {
        $kept = [];

        foreach ($deliverables as $row) {
            $row = $this->cleanDeliverable($row);

            if ($row === null) {
                continue;
            }

            $id = $row['id'] ?? null;
            unset($row['id']);

            if ($id && $existing = $rate->deliverables()->whereKey($id)->first()) {
                $existing->update($row);
                $kept[] = $existing->id;

                continue;
            }

            // Match on title + platform so re-uploading a file updates rather than duplicates.
            $deliverable = Deliverable::updateOrCreate(
                [
                    'influencer_rate_id' => $rate->id,
                    'title' => $row['title'],
                    'platform' => $row['platform'] ?? null,
                ],
                $row
            );

            $kept[] = $deliverable->id;
        }

        if ($sync) {
            $rate->deliverables()->whereNotIn('id', $kept ?: [0])->delete();
        }
    }

    /**
     * @param  array<string, mixed>  $row
     * @return array<string, mixed>|null null when the row is entirely blank
     */
    private function cleanDeliverable(array $row): ?array
    {
        $row = array_map(fn ($value) => is_string($value) ? trim($value) : $value, $row);
        $row = array_filter($row, fn ($value) => $value !== '' && $value !== null);

        if (empty($row) || (count($row) === 1 && isset($row['id']))) {
            return null;
        }

        $row['title'] = $row['title'] ?? 'Content';
        $row['type'] = $row['type'] ?? 'content';
        $row['status'] = $row['status'] ?? (isset($row['content_url']) ? 'published' : 'pending');

        return $row;
    }

    /**
     * @param  array<int, array<string, mixed>>  $accounts
     */
    private function writeSocialAccounts(Influencer $influencer, array $accounts): void
    {
        foreach ($accounts as $account) {
            $account = array_filter(
                array_map(fn ($value) => is_string($value) ? trim($value) : $value, $account),
                fn ($value) => $value !== '' && $value !== null
            );

            if (empty($account['platform']) || empty($account['handle'])) {
                continue;
            }

            SocialAccount::updateOrCreate(
                [
                    'influencer_id' => $influencer->id,
                    'platform' => $account['platform'],
                    'handle' => $account['handle'],
                ],
                $account
            );
        }
    }

    /**
     * Finds a dimension row by name (case-insensitively) or creates it.
     *
     * @param  class-string<Model>  $model
     */
    public function resolve(string $model, string $name): Model
    {
        $name = trim($name);

        $existing = $model::query()
            ->whereRaw('LOWER(name) = ?', [mb_strtolower($name)])
            ->first();

        return $existing ?: $model::create(['name' => $name]);
    }
}
