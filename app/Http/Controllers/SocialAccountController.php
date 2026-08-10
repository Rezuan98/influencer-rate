<?php

namespace App\Http\Controllers;

use App\Models\Influencer;
use App\Models\SocialAccount;
use Illuminate\Http\Request;

class SocialAccountController extends Controller
{
    public function store(Request $request, Influencer $influencer)
    {
        $data = $request->validate([
            'platform' => 'required|in:facebook,instagram,tiktok,youtube',
            'handle' => 'required|string|max:255',
            'url' => 'nullable|url|max:2048',
            'followers' => 'nullable|integer|min:0',
            'engagement_rate' => 'nullable|numeric|min:0|max:100',
        ]);

        $influencer->socialAccounts()->create($data);

        return back()->with('success', 'Social account added successfully.');
    }

    public function destroy(SocialAccount $socialAccount)
    {
        $socialAccount->delete();

        return back()->with('success', 'Social account removed.');
    }
}
