<?php

namespace App\Http\Controllers;

use App\Models\BusinessUnit;
use App\Models\Brand;
use App\Models\Agency;
use App\Models\Influencer;
use App\Models\Campaign;
use App\Models\InfluencerRate;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        // Get basic statistics
        $stats = [
            'business_units' => BusinessUnit::count(),
            'brands' => Brand::count(),
            'agencies' => Agency::count(),
            'influencers' => Influencer::count(),
            'campaigns' => Campaign::count(),
            'total_budget' => InfluencerRate::sum('total_amount'),
        ];

        // Get recent influencer rates (last 10)
        $recentRates = InfluencerRate::with(['influencer', 'campaign', 'brand'])
                                   ->latest()
                                   ->limit(10)
                                   ->get();

        // Get top performing campaigns by budget
        $topCampaigns = Campaign::withSum('influencerRates', 'total_amount')
                              ->withCount('influencerRates')
                              ->having('influencer_rates_sum_total_amount', '>', 0)
                              ->orderByDesc('influencer_rates_sum_total_amount')
                              ->limit(5)
                              ->get()
                              ->map(function ($campaign) {
                                  $campaign->total_budget = $campaign->influencer_rates_sum_total_amount ?? 0;
                                  return $campaign;
                              });

        return view('home.index', compact('stats', 'recentRates', 'topCampaigns'));
    }
}