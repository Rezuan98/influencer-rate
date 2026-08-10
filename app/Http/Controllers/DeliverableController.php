<?php

namespace App\Http\Controllers;

use App\Models\Deliverable;
use App\Models\InfluencerRate;
use Illuminate\Http\Request;

class DeliverableController extends Controller
{
    public function store(Request $request, InfluencerRate $influencerRate)
    {
        $influencerRate->deliverables()->create($this->validated($request));

        return back()->with('success', 'Deliverable added successfully.');
    }

    public function update(Request $request, Deliverable $deliverable)
    {
        $deliverable->update($this->validated($request));

        return back()->with('success', 'Deliverable updated successfully.');
    }

    public function destroy(Deliverable $deliverable)
    {
        $deliverable->delete();

        return back()->with('success', 'Deliverable deleted successfully.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'title' => 'required|string|max:255',
            'type' => 'required|string|max:100',
            'platform' => 'nullable|in:facebook,instagram,tiktok,youtube',
            'status' => 'required|in:pending,in_progress,submitted,published,rejected',
            'due_date' => 'nullable|date',
            'published_at' => 'nullable|date',
            'content_url' => 'nullable|url|max:2048',
            'views' => 'nullable|integer|min:0',
            'reach' => 'nullable|integer|min:0',
            'likes' => 'nullable|integer|min:0',
            'comments' => 'nullable|integer|min:0',
            'shares' => 'nullable|integer|min:0',
            'notes' => 'nullable|string|max:1000',
        ]);
    }
}
