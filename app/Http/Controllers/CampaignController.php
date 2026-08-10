<?php

namespace App\Http\Controllers;

use App\Models\Campaign;
use Illuminate\Http\Request;

class CampaignController extends Controller
{
    public function index(Request $request)
    {
        $campaigns = Campaign::withCount('influencerRates')
            ->withSum('influencerRates', 'total_amount')
            ->when($request->filled('search'), fn ($q) => $q->where('name', 'like', '%'.$request->search.'%'))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('campaigns.index', compact('campaigns'));
    }

    public function create()
    {
        return view('campaigns.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        Campaign::create([
            'name' => $request->name,
        ]);

        return redirect()->route('campaigns.index')
                         ->with('success', 'Campaign created successfully.');
    }

    public function show(Campaign $campaign)
    {
        $campaign->load([
            'influencerRates.businessUnit',
            'influencerRates.brand',
            'influencerRates.agency',
            'influencerRates.influencer',
            'influencerRates.deliverables',
        ]);

        // Get total budget for this campaign
        $totalBudget = $campaign->influencerRates()->sum('total_amount');

        // Per-influencer performance rollup
        $roster = $campaign->influencerRates->map(function ($rate) {
            $published = $rate->deliverables->where('status', 'published');
            $views = $published->sum('views');

            return (object) [
                'rate' => $rate,
                'views' => $views,
                'engagement' => $published->sum(fn ($d) => $d->engagement),
                'published' => $published->count(),
                'pending' => $rate->deliverables->count() - $published->count(),
                'cost_per_kview' => $views > 0 ? $rate->total_amount / ($views / 1000) : null,
            ];
        })->sortByDesc('views')->values();

        $totals = [
            'views' => $roster->sum('views'),
            'engagement' => $roster->sum('engagement'),
            'published' => $roster->sum('published'),
            'cost_per_kview' => $roster->sum('views') > 0
                ? $totalBudget / ($roster->sum('views') / 1000)
                : null,
        ];

        return view('campaigns.show', compact('campaign', 'totalBudget', 'roster', 'totals'));
    }

    public function edit(Campaign $campaign)
    {
        return view('campaigns.edit', compact('campaign'));
    }

    public function update(Request $request, Campaign $campaign)
    {
        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        $campaign->update([
            'name' => $request->name,
        ]);

        return redirect()->route('campaigns.index')
                         ->with('success', 'Campaign updated successfully.');
    }

    public function destroy(Campaign $campaign)
    {
        $campaign->delete();

        return redirect()->route('campaigns.index')
                         ->with('success', 'Campaign deleted successfully.');
    }

    // Get campaign influencers and rates
    
}