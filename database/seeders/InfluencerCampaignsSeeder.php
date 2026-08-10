<?php

namespace Database\Seeders;

use App\Models\Agency;
use App\Models\Brand;
use App\Models\BusinessUnit;
use App\Models\Campaign;
use App\Models\Influencer;
use App\Models\InfluencerRate;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

class InfluencerCampaignsSeeder extends Seeder
{
    /**
     * Import engagements exported from "Unilever Influencer Campaigns 2025.xlsx"
     * (see database/data/influencer_campaigns_2025.json).
     */
    public function run(): void
    {
        $path = database_path('data/influencer_campaigns_2025.json');
        $engagements = json_decode(file_get_contents($path), true);

        foreach ($engagements as $row) {
            $bu = BusinessUnit::firstOrCreate(['name' => $row['bu']]);
            $brand = Brand::firstOrCreate(['name' => $row['brand']]);
            $agency = Agency::firstOrCreate(['name' => $row['agency']]);
            $campaign = Campaign::firstOrCreate(['name' => $row['campaign']]);
            $influencer = Influencer::firstOrCreate(['name' => $row['influencer']]);

            $bu->brands()->syncWithoutDetaching([$brand->id]);
            $brand->agencies()->syncWithoutDetaching([$agency->id]);

            $rate = InfluencerRate::updateOrCreate(
                [
                    'business_unit_id' => $bu->id,
                    'brand_id' => $brand->id,
                    'agency_id' => $agency->id,
                    'influencer_id' => $influencer->id,
                    'campaign_id' => $campaign->id,
                ],
                [
                    'total_amount' => $row['rate'],
                    'content_overview' => $row['overview'],
                ]
            );

            foreach ($row['contents'] as $content) {
                if (empty($content['posts'])) {
                    $this->upsertDeliverable($rate->id, $content, null, null);
                    continue;
                }
                foreach ($content['posts'] as $platform => $post) {
                    $this->upsertDeliverable($rate->id, $content, $platform, $post);
                }
            }
        }
    }

    private function upsertDeliverable(int $rateId, array $content, ?string $platform, ?array $post): void
    {
        $title = $content['no'].($platform ? ' — '.ucfirst($platform) : '');

        \App\Models\Deliverable::updateOrCreate(
            ['influencer_rate_id' => $rateId, 'title' => $title],
            [
                'type' => $content['type'],
                'platform' => $platform,
                'status' => $post ? 'published' : 'pending',
                'published_at' => $this->parseMonth($content['month']),
                'content_url' => $post['url'] ?? null,
                'views' => $post['views'] ?? null,
                'reach' => $post['reach'] ?? null,
                'likes' => $post['likes'] ?? null,
                'comments' => $post['comments'] ?? null,
                'shares' => $post['shares'] ?? null,
                'notes' => $content['month'] ? 'Publication: '.$content['month'] : null,
            ]
        );
    }

    private function parseMonth(?string $month): ?Carbon
    {
        if (! $month) {
            return null;
        }

        try {
            return Carbon::createFromFormat('F Y', $month.' 2025')->startOfMonth();
        } catch (\Exception) {
            return null; // ranges like "Feb-April" stay in notes only
        }
    }
}
