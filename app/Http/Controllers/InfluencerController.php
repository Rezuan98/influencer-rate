<?php

namespace App\Http\Controllers;

use App\Models\Influencer;
use Illuminate\Http\Request;

class InfluencerController extends Controller
{
    public function index()
    {
        $influencers = Influencer::withCount('influencerRates')->latest()->paginate(15);
        return view('influencers.index', compact('influencers'));
    }

    public function create()
    {
        return view('influencers.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        Influencer::create([
            'name' => $request->name,
        ]);

        return redirect()->route('influencers.index')
                         ->with('success', 'Influencer created successfully.');
    }

    public function show(Influencer $influencer)
    {
        $influencer->load([
            'influencerRates.businessUnit',
            'influencerRates.brand', 
            'influencerRates.agency',
            'influencerRates.campaign'
        ]);
        
        return view('influencers.show', compact('influencer'));
    }

    public function edit(Influencer $influencer)
    {
        return view('influencers.edit', compact('influencer'));
    }

    public function update(Request $request, Influencer $influencer)
    {
        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        $influencer->update([
            'name' => $request->name,
        ]);

        return redirect()->route('influencers.index')
                         ->with('success', 'Influencer updated successfully.');
    }

    public function destroy(Influencer $influencer)
    {
        $influencer->delete();

        return redirect()->route('influencers.index')
                         ->with('success', 'Influencer deleted successfully.');
    }

    // Get influencer rates/campaigns
    public function rates(Influencer $influencer)
    {
        $rates = $influencer->influencerRates()
                           ->with(['businessUnit', 'brand', 'agency', 'campaign'])
                           ->latest()
                           ->paginate(10);
                           
        return view('influencers.rates', compact('influencer', 'rates'));
    }
}