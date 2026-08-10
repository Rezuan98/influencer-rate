<?php

namespace App\Http\Controllers;

use App\Models\InfluencerRate;
use App\Models\BusinessUnit;
use App\Models\Brand;
use App\Models\Agency;
use App\Models\Influencer;
use App\Models\Campaign;
use Illuminate\Http\Request;

class InfluencerRateController extends Controller
{
    public function index(Request $request)
{
    // Base query with eager loading
    $query = InfluencerRate::with([
        'businessUnit', 
        'brand', 
        'agency', 
        'influencer', 
        'campaign'
    ]);

    // Apply filters if present
    if ($request->filled('brand')) {
        $query->where('brand_id', $request->brand);
    }
    
    if ($request->filled('agency')) {
        $query->where('agency_id', $request->agency);
    }
    
    if ($request->filled('campaign')) {
        $query->where('campaign_id', $request->campaign);
    }
    
    if ($request->filled('search')) {
        $search = $request->search;
        $query->whereHas('influencer', function($q) use ($search) {
            $q->where('name', 'like', "%{$search}%");
        });
    }

    // Get paginated results
    $influencerRates = $query->latest()->paginate(15);

    // Calculate statistics
    $allRates = InfluencerRate::all();
    $totalBudget = $allRates->sum('total_amount');
    $uniqueInfluencers = $allRates->pluck('influencer_id')->unique()->count();
    $activeCampaigns = $allRates->pluck('campaign_id')->unique()->count();

    // Get filter data
    $filterBrands = Brand::all();
    $filterAgencies = Agency::all();
    $filterCampaigns = Campaign::all();

    // Get top brands by budget
    $topBrands = Brand::withCount('influencerRates')
        ->withSum('influencerRates', 'total_amount')
        ->whereHas('influencerRates', fn ($q) => $q->where('total_amount', '>', 0))
        ->orderByDesc('influencer_rates_sum_total_amount')
        ->get()
        ->map(function($brand) {
            $brand->total_budget = $brand->influencer_rates_sum_total_amount ?? 0;
            return $brand;
        });

    // Get top influencers by earnings
    $topInfluencers = Influencer::withCount('influencerRates')
        ->withSum('influencerRates', 'total_amount')
        ->whereHas('influencerRates', fn ($q) => $q->where('total_amount', '>', 0))
        ->orderByDesc('influencer_rates_sum_total_amount')
        ->get()
        ->map(function($influencer) {
            $influencer->total_earnings = $influencer->influencer_rates_sum_total_amount ?? 0;
            return $influencer;
        });
    
    return view('influencer-rates.index', compact(
        'influencerRates',
        'totalBudget',
        'uniqueInfluencers', 
        'activeCampaigns',
        'filterBrands',
        'filterAgencies',
        'filterCampaigns',
        'topBrands',
        'topInfluencers'
    ));
}

    public function create()
    {
        $businessUnits = BusinessUnit::all();
        $brands = Brand::all();
        $agencies = Agency::all();
        $influencers = Influencer::all();
        $campaigns = Campaign::all();
        
        return view('influencer-rates.create', compact(
            'businessUnits', 
            'brands', 
            'agencies', 
            'influencers', 
            'campaigns'
        ));
    }

    public function store(Request $request)
    {
        $request->validate([
            'business_unit_id' => 'required|exists:business_units,id',
            'brand_id' => 'required|exists:brands,id',
            'agency_id' => 'required|exists:agencies,id',
            'influencer_id' => 'required|exists:influencers,id',
            'campaign_id' => 'required|exists:campaigns,id',
            'total_amount' => 'required|numeric|min:0',
            'content_overview' => 'required|string|max:1000',
        ]);

        // Check if this combination already exists
        $exists = InfluencerRate::where([
            'business_unit_id' => $request->business_unit_id,
            'brand_id' => $request->brand_id,
            'agency_id' => $request->agency_id,
            'influencer_id' => $request->influencer_id,
            'campaign_id' => $request->campaign_id,
        ])->exists();

        if ($exists) {
            return redirect()->back()
                           ->withInput()
                           ->withErrors(['combination' => 'This combination already exists.']);
        }

        InfluencerRate::create([
            'business_unit_id' => $request->business_unit_id,
            'brand_id' => $request->brand_id,
            'agency_id' => $request->agency_id,
            'influencer_id' => $request->influencer_id,
            'campaign_id' => $request->campaign_id,
            'total_amount' => $request->total_amount,
            'content_overview' => $request->content_overview,
        ]);

        return redirect()->route('influencer-rates.index')
                         ->with('success', 'Influencer Rate created successfully.');
    }

    public function show(InfluencerRate $influencerRate)
    {
        $influencerRate->load([
            'businessUnit',
            'brand',
            'agency',
            'influencer',
            'campaign',
            'deliverables'
        ]);
        
        // Get related rates from the same campaign or same influencer (excluding current rate)
        $relatedRates = InfluencerRate::where(function($query) use ($influencerRate) {
            $query->where('campaign_id', $influencerRate->campaign_id)
                  ->orWhere('influencer_id', $influencerRate->influencer_id);
        })
        ->where('id', '!=', $influencerRate->id)
        ->with(['influencer', 'campaign'])
        ->latest()
        ->limit(6)
        ->get();
        
        return view('influencer-rates.show', compact('influencerRate', 'relatedRates'));
    }


    public function edit(InfluencerRate $influencerRate)
    {
        $businessUnits = BusinessUnit::all();
        $brands = Brand::all();
        $agencies = Agency::all();
        $influencers = Influencer::all();
        $campaigns = Campaign::all();
        
        return view('influencer-rates.edit', compact(
            'influencerRate',
            'businessUnits', 
            'brands', 
            'agencies', 
            'influencers', 
            'campaigns'
        ));
    }

    public function update(Request $request, InfluencerRate $influencerRate)
    {
        $request->validate([
            'business_unit_id' => 'required|exists:business_units,id',
            'brand_id' => 'required|exists:brands,id',
            'agency_id' => 'required|exists:agencies,id',
            'influencer_id' => 'required|exists:influencers,id',
            'campaign_id' => 'required|exists:campaigns,id',
            'total_amount' => 'required|numeric|min:0',
            'content_overview' => 'required|string|max:1000',
        ]);

        // Check if this combination already exists (excluding current record)
        $exists = InfluencerRate::where([
            'business_unit_id' => $request->business_unit_id,
            'brand_id' => $request->brand_id,
            'agency_id' => $request->agency_id,
            'influencer_id' => $request->influencer_id,
            'campaign_id' => $request->campaign_id,
        ])->where('id', '!=', $influencerRate->id)->exists();

        if ($exists) {
            return redirect()->back()
                           ->withInput()
                           ->withErrors(['combination' => 'This combination already exists.']);
        }

        $influencerRate->update([
            'business_unit_id' => $request->business_unit_id,
            'brand_id' => $request->brand_id,
            'agency_id' => $request->agency_id,
            'influencer_id' => $request->influencer_id,
            'campaign_id' => $request->campaign_id,
            'total_amount' => $request->total_amount,
            'content_overview' => $request->content_overview,
        ]);

        return redirect()->route('influencer-rates.index')
                         ->with('success', 'Influencer Rate updated successfully.');
    }

    public function destroy(InfluencerRate $influencerRate)
    {
        $influencerRate->delete();

        return redirect()->route('influencer-rates.index')
                         ->with('success', 'Influencer Rate deleted successfully.');
    }

    // Filter methods
    public function filterByBusinessUnit($businessUnitId)
    {
        $influencerRates = InfluencerRate::byBusinessUnit($businessUnitId)
                                       ->with(['businessUnit', 'brand', 'agency', 'influencer', 'campaign'])
                                       ->latest()
                                       ->paginate(15);
        
        $businessUnit = BusinessUnit::find($businessUnitId);
        
        return view('influencer-rates.filtered', compact('influencerRates', 'businessUnit'));
    }

    public function filterByBrand($brandId)
    {
        $influencerRates = InfluencerRate::byBrand($brandId)
                                       ->with(['businessUnit', 'brand', 'agency', 'influencer', 'campaign'])
                                       ->latest()
                                       ->paginate(15);
        
        $brand = Brand::find($brandId);
        
        return view('influencer-rates.filtered', compact('influencerRates', 'brand'));
    }

    public function filterByAgency($agencyId)
    {
        $influencerRates = InfluencerRate::byAgency($agencyId)
                                       ->with(['businessUnit', 'brand', 'agency', 'influencer', 'campaign'])
                                       ->latest()
                                       ->paginate(15);
        
        $agency = Agency::find($agencyId);
        
        return view('influencer-rates.filtered', compact('influencerRates', 'agency'));
    }

    public function filterByInfluencer($influencerId)
    {
        $influencerRates = InfluencerRate::byInfluencer($influencerId)
                                       ->with(['businessUnit', 'brand', 'agency', 'influencer', 'campaign'])
                                       ->latest()
                                       ->paginate(15);
        
        $influencer = Influencer::find($influencerId);
        
        return view('influencer-rates.filtered', compact('influencerRates', 'influencer'));
    }

    public function filterByCampaign($campaignId)
    {
        $influencerRates = InfluencerRate::byCampaign($campaignId)
                                       ->with(['businessUnit', 'brand', 'agency', 'influencer', 'campaign'])
                                       ->latest()
                                       ->paginate(15);
        
        $campaign = Campaign::find($campaignId);
        
        return view('influencer-rates.filtered', compact('influencerRates', 'campaign'));
    }

    // Ajax methods for dynamic dropdowns
    public function getBrandsByBusinessUnit($businessUnitId)
    {
        $businessUnit = BusinessUnit::find($businessUnitId);
        $brands = $businessUnit ? $businessUnit->brands : collect();
        
        return response()->json($brands);
    }

    public function getAgenciesByBrand($brandId)
    {
        $brand = Brand::find($brandId);
        $agencies = $brand ? $brand->agencies : collect();
        
        return response()->json($agencies);
    }
}