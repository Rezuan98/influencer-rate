<?php

namespace App\Http\Controllers;

use App\Models\Influencer;
use Illuminate\Http\Request;

class InfluencerController extends Controller
{
    public function index(Request $request)
    {
        $influencers = Influencer::withCount('influencerRates')
            ->withSum('influencerRates', 'total_amount')
            ->withSum('deliverables', 'views')
            ->when($request->filled('search'), fn ($q) => $q->where('name', 'like', '%'.$request->search.'%'))
            ->latest()
            ->paginate(15)
            ->withQueryString();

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
            'influencerRates.campaign',
            'influencerRates.deliverables',
            'socialAccounts',
        ]);

        $deliverables = $influencer->influencerRates->flatMap->deliverables;
        $published = $deliverables->where('status', 'published');

        $performance = [
            'total_views' => $published->sum('views'),
            'total_engagement' => $published->sum(fn ($d) => $d->engagement),
            'published_count' => $published->count(),
            'pending_count' => $deliverables->where('status', '!=', 'published')->count(),
            'by_platform' => $published->whereNotNull('platform')
                ->groupBy('platform')
                ->map(fn ($group) => [
                    'count' => $group->count(),
                    'views' => $group->sum('views'),
                    'engagement' => $group->sum(fn ($d) => $d->engagement),
                ]),
        ];

        return view('influencers.show', compact('influencer', 'performance'));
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