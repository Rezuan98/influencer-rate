<?php

namespace App\Http\Controllers;

use App\Models\Brand;
use Illuminate\Http\Request;

class BrandController extends Controller
{
    public function index()
    {
        $brands = Brand::with([
                        'activeBusinessUnits', 
                        'activeAgencies', 
                        'influencerRates.influencer', 
                        'influencerRates.campaign'
                    ])
                    ->latest()
                    ->paginate(15);
        return view('brands.index', compact('brands'));
    }

    public function create()
    {
        return view('brands.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:brands,name',
        ]);

        Brand::create([
            'name' => $request->name,
        ]);

        return redirect()->route('brands.index')
                         ->with('success', 'Brand created successfully.');
    }

    public function show(Brand $brand)
    {
        $brand->load([
            'activeBusinessUnits', 
            'activeAgencies', 
            'influencerRates.influencer', 
            'influencerRates.campaign',
            'influencerRates.businessUnit',
            'influencerRates.agency'
        ]);
        
        return view('brands.show', compact('brand'));
    }

    public function edit(Brand $brand)
    {
        $brand->load(['activeBusinessUnits', 'activeAgencies', 'influencerRates']);
        return view('brands.edit', compact('brand'));
    }

    public function update(Request $request, Brand $brand)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:brands,name,' . $brand->id,
        ]);

        $brand->update([
            'name' => $request->name,
        ]);

        return redirect()->route('brands.index')
                         ->with('success', 'Brand updated successfully.');
    }

    public function destroy(Brand $brand)
    {
        $brand->delete();

        return redirect()->route('brands.index')
                         ->with('success', 'Brand deleted successfully.');
    }
}