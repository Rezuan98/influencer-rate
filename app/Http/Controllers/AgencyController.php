<?php

namespace App\Http\Controllers;

use App\Models\Agency;
use App\Models\Brand;
use Illuminate\Http\Request;

class AgencyController extends Controller
{
    public function index()
    {
        $agencies = Agency::with(['activeBrands', 'influencerRates'])
                         ->latest()
                         ->paginate(15);

        return view('agencies.index', compact('agencies'));
    }

    public function create()
    {
        return view('agencies.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:agencies,name',
        ]);

        Agency::create([
            'name' => $request->name,
        ]);

        return redirect()->route('agencies.index')
                         ->with('success', 'Agency created successfully.');
    }

    public function show(Agency $agency)
    {
        $agency->load([
            'activeBrands',
            'influencerRates.influencer',
            'influencerRates.campaign',
            'influencerRates.brand',
            'influencerRates.businessUnit'
        ]);
        
        return view('agencies.show', compact('agency'));
    }

    public function edit(Agency $agency)
    {
        $agency->load(['activeBrands', 'influencerRates']);
        return view('agencies.edit', compact('agency'));
    }

    public function update(Request $request, Agency $agency)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:agencies,name,' . $agency->id,
        ]);

        $agency->update([
            'name' => $request->name,
        ]);

        return redirect()->route('agencies.show', $agency)
                         ->with('success', 'Agency updated successfully.');
    }

    public function destroy(Agency $agency)
    {
        $agencyName = $agency->name;
        $agency->delete();

        return redirect()->route('agencies.index')
                         ->with('success', "Agency '{$agencyName}' deleted successfully.");
    }
}