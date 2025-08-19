<?php

namespace App\Http\Controllers;

use App\Models\BusinessUnit;
use Illuminate\Http\Request;

class BusinessUnitController extends Controller
{
    public function index()
{
    $businessUnits = BusinessUnit::with(['activeBrands', 'influencerRates'])
                                ->latest()
                                ->paginate(15);

    // Calculate stats for the header
    $allBusinessUnits = BusinessUnit::with(['activeBrands', 'influencerRates'])->get();
    $stats = [
        'total_units' => $allBusinessUnits->count(),
        'active_units' => $allBusinessUnits->filter(function($bu) { 
            return $bu->activeBrands->count() > 0; 
        })->count(),
        'total_brand_connections' => $allBusinessUnits->sum(function($bu) { 
            return $bu->activeBrands->count(); 
        }),
        'total_budget' => $allBusinessUnits->sum(function($bu) { 
            return $bu->influencerRates->sum('total_amount'); 
        })
    ];
    
    return view('business-units.index', compact('businessUnits', 'stats'));
}

    public function create()
    {
        return view('business-units.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:business_units,name',
        ]);

        BusinessUnit::create([
            'name' => $request->name,
        ]);

        return redirect()->route('business-units.index')
                         ->with('success', 'Business Unit created successfully.');
    }

    public function show(BusinessUnit $businessUnit)
    {
        $businessUnit->load([
            'activeBrands', 
            'influencerRates.influencer', 
            'influencerRates.campaign', 
            'influencerRates.brand',
            'influencerRates.agency'
        ]);
        
        return view('business-units.show', compact('businessUnit'));
    }

    public function edit(BusinessUnit $businessUnit)
    {
        return view('business-units.edit', compact('businessUnit'));
    }

    public function update(Request $request, BusinessUnit $businessUnit)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:business_units,name,' . $businessUnit->id,
        ]);

        $businessUnit->update([
            'name' => $request->name,
        ]);

        return redirect()->route('business-units.index')
                         ->with('success', 'Business Unit updated successfully.');
    }

    public function destroy(BusinessUnit $businessUnit)
    {
        $businessUnit->delete();
        return redirect()->route('business-units.index')
                         ->with('success', 'Business Unit deleted successfully.');
    }
}