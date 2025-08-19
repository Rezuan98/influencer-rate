<?php

namespace App\Http\Controllers;

use App\Models\Campaign;
use Illuminate\Http\Request;

class CampaignController extends Controller
{
    public function index()
    {
        $campaigns = Campaign::withCount('influencerRates')->latest()->paginate(15);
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
            'influencerRates.influencer'
        ]);
        
        // Get total budget for this campaign
        $totalBudget = $campaign->influencerRates()->sum('total_amount');
        
        return view('campaigns.show', compact('campaign', 'totalBudget'));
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