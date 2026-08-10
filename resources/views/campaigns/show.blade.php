{{-- File: resources/views/campaigns/show.blade.php --}}
@extends('home.home')

@section('title', $campaign->name . ' - Campaigns')
@section('page-title', 'Campaign Details')

@section('content')
<!-- Campaign Header -->
<div class="bg-white rounded-3 shadow-sm p-4 mb-4">
    <div class="row align-items-center">
        <div class="col-md-8">
            <div class="d-flex align-items-center">
                <div class="user-avatar me-4" style="width: 60px; height: 60px; font-size: 1.5rem; background: linear-gradient(135deg, #6366f1, #8b5cf6);">
                    {{ substr($campaign->name, 0, 1) }}
                </div>
                <div>
                    <h3 class="mb-1">{{ $campaign->name }}</h3>
                    <p class="text-muted mb-2">Marketing Campaign</p>
                    <div class="d-flex gap-3">
                        <span class="badge bg-{{ $campaign->influencerRates->count() > 0 ? 'success' : 'secondary' }}">
                            {{ $campaign->influencerRates->count() }} Influencers
                        </span>
                        <span class="badge" style="background: linear-gradient(135deg, #f59e0b, #d97706); color: white;">
                            <strong>৳</strong>{{ number_format($campaign->influencerRates->sum('total_amount'), 0) }} Total Budget
                        </span>
                        <span class="badge bg-info">
                            {{ $campaign->influencerRates->pluck('brand_id')->unique()->count() }} Brands
                        </span>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4 text-md-end">
            <div class="d-flex flex-column flex-md-row gap-2">
                <a href="{{ route('campaigns.edit', $campaign) }}" class="btn btn-outline-primary">
                    <i class="fas fa-edit me-2"></i>Edit Campaign
                </a>
                <a href="{{ route('influencer-rates.create') }}?campaign={{ $campaign->id }}" class="action-btn">
                    <i class="fas fa-plus me-2"></i>Add Influencer
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Stats Cards -->
<div class="row g-4 mb-4">
    <div class="col-xl-3 col-md-6">
        <div class="stat-card primary">
            <div class="stat-icon">
                <i class="fas fa-users"></i>
            </div>
            <div class="stat-number text-primary">{{ $campaign->influencerRates->count() }}</div>
            <div class="stat-label">Total Influencers</div>
        </div>
    </div>
    
    <div class="col-xl-3 col-md-6">
        <div class="stat-card success">
            <div class="stat-icon">
                <i class="fas fa-dollar-sign"></i>
            </div>
            <div class="stat-number text-success"><strong>৳</strong>{{ number_format($campaign->influencerRates->sum('total_amount'), 2) }}</div>
            <div class="stat-label">Total Budget</div>
        </div>
    </div>
    
    <div class="col-xl-3 col-md-6">
        <div class="stat-card warning">
            <div class="stat-icon">
                <i class="fas fa-tags"></i>
            </div>
            <div class="stat-number text-warning">{{ $campaign->influencerRates->pluck('brand_id')->unique()->count() }}</div>
            <div class="stat-label">Brands Involved</div>
        </div>
    </div>
    
    <div class="col-xl-3 col-md-6">
        <div class="stat-card info">
            <div class="stat-icon">
                <i class="fas fa-chart-line"></i>
            </div>
            <div class="stat-number text-info">
                @if($campaign->influencerRates->count() > 0)
                    <strong>৳</strong>{{ number_format($campaign->influencerRates->avg('total_amount'), 0) }}
                @else
                    $0
                @endif
            </div>
            <div class="stat-label">Avg Influencer Value</div>
        </div>
    </div>
</div>

<!-- Campaign Performance -->
<div class="row g-4 mb-4">
    <div class="col-xl-3 col-md-6">
        <div class="stat-card info">
            <div class="stat-icon"><i class="fas fa-eye"></i></div>
            <div class="stat-number text-info">{{ number_format($totals['views']) }}</div>
            <div class="stat-label">Total Views</div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6">
        <div class="stat-card danger">
            <div class="stat-icon"><i class="fas fa-heart"></i></div>
            <div class="stat-number text-danger">{{ number_format($totals['engagement']) }}</div>
            <div class="stat-label">Total Engagement</div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6">
        <div class="stat-card success">
            <div class="stat-icon"><i class="fas fa-photo-video"></i></div>
            <div class="stat-number text-success">{{ $totals['published'] }}</div>
            <div class="stat-label">Published Posts</div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6">
        <div class="stat-card warning">
            <div class="stat-icon"><i class="fas fa-coins"></i></div>
            <div class="stat-number text-warning">
                @if($totals['cost_per_kview'])
                    <strong>৳</strong>{{ number_format($totals['cost_per_kview'], 0) }}
                @else
                    -
                @endif
            </div>
            <div class="stat-label">Cost per 1K Views</div>
        </div>
    </div>
</div>

<!-- Influencer Performance Leaderboard -->
<div class="bg-white rounded-3 shadow-sm p-4 mb-4">
    <h5 class="mb-4"><i class="fas fa-trophy text-warning me-2"></i>Influencer Performance</h5>
    @if($roster->count() > 0)
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="border-0 fw-semibold">#</th>
                        <th class="border-0 fw-semibold">Influencer</th>
                        <th class="border-0 fw-semibold">Budget</th>
                        <th class="border-0 fw-semibold">Published</th>
                        <th class="border-0 fw-semibold">Pending</th>
                        <th class="border-0 fw-semibold">Views</th>
                        <th class="border-0 fw-semibold">Engagement</th>
                        <th class="border-0 fw-semibold">৳ / 1K Views</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($roster as $entry)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>
                            <a href="{{ route('influencers.show', $entry->rate->influencer) }}" class="fw-semibold text-decoration-none">
                                {{ $entry->rate->influencer->name }}
                            </a>
                            <small class="text-muted d-block">{{ $entry->rate->brand->name }} · {{ $entry->rate->agency->name }}</small>
                        </td>
                        <td class="fw-semibold text-success"><strong>৳</strong>{{ number_format($entry->rate->total_amount, 0) }}</td>
                        <td><span class="badge bg-success">{{ $entry->published }}</span></td>
                        <td>
                            @if($entry->pending > 0)
                                <span class="badge bg-warning text-dark">{{ $entry->pending }}</span>
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>
                        <td class="fw-semibold text-info">{{ $entry->views ? number_format($entry->views) : '-' }}</td>
                        <td class="text-danger">{{ $entry->engagement ? number_format($entry->engagement) : '-' }}</td>
                        <td>
                            @if($entry->cost_per_kview)
                                <strong>৳</strong>{{ number_format($entry->cost_per_kview, 0) }}
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @else
        <p class="text-muted mb-0">No influencers assigned to this campaign yet.</p>
    @endif
</div>

<div class="row g-4">
    <!-- Campaign Influencers -->
    <div class="col-xl-8">
        <div class="bg-white rounded-3 shadow-sm p-4">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h5 class="mb-0">
                    <i class="fas fa-users text-warning me-2"></i>
                    Campaign Influencers
                </h5>
                @if($campaign->influencerRates->count() > 0)
                <a href="{{ route('influencer-rates.filter.campaign', $campaign) }}" class="btn btn-sm btn-outline-primary">
                    <i class="fas fa-external-link-alt me-1"></i>View All
                </a>
                @endif
            </div>
            
            @if($campaign->influencerRates->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="border-0 fw-semibold">Influencer</th>
                                <th class="border-0 fw-semibold">Brand</th>
                                <th class="border-0 fw-semibold">Agency</th>
                                <th class="border-0 fw-semibold">Amount</th>
                                <th class="border-0 fw-semibold">Content Overview</th>
                                <th class="border-0 fw-semibold">Date Added</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($campaign->influencerRates->sortByDesc('total_amount')->take(10) as $rate)
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="user-avatar me-3" style="width: 35px; height: 35px; background: linear-gradient(135deg, #f59e0b, #d97706);">
                                            {{ substr($rate->influencer->name, 0, 1) }}
                                        </div>
                                        <div>
                                            <div class="fw-semibold">{{ $rate->influencer->name }}</div>
                                            <small class="text-muted">Content Creator</small>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <span class="badge" style="background: linear-gradient(135deg, #10b981, #059669); color: white;">
                                        {{ $rate->brand->name }}
                                    </span>
                                </td>
                                <td>
                                    <span class="badge" style="background: linear-gradient(135deg, #8b5cf6, #a855f7); color: white;">
                                        {{ $rate->agency->name }}
                                    </span>
                                </td>
                                <td>
                                    <span class="fw-bold text-success"><strong>৳</strong>{{ number_format($rate->total_amount, 2) }}</span>
                                </td>
                                <td>
                                    <small class="text-muted">{{ Str::limit($rate->content_overview, 40) }}</small>
                                </td>
                                <td>
                                    <small class="text-muted">{{ $rate->created_at->format('M d, Y') }}</small>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                
                @if($campaign->influencerRates->count() > 10)
                    <div class="text-center mt-3 pt-3 border-top">
                        <small class="text-muted">Showing 10 of {{ $campaign->influencerRates->count() }} influencers</small>
                        <br>
                        <a href="{{ route('influencer-rates.filter.campaign', $campaign) }}" class="btn btn-sm btn-outline-primary mt-2">
                            View All Influencers
                        </a>
                    </div>
                @endif
            @else
                <div class="text-center py-5">
                    <i class="fas fa-users fa-4x text-muted mb-3" style="opacity: 0.3;"></i>
                    <h6 class="text-muted mb-3">No Influencers Added</h6>
                    <p class="text-muted mb-4">Start building your campaign by adding influencers.</p>
                    <a href="{{ route('influencer-rates.create') }}?campaign={{ $campaign->id }}" class="btn btn-primary">
                        <i class="fas fa-plus me-2"></i>Add First Influencer
                    </a>
                </div>
            @endif
        </div>
    </div>

    <!-- Campaign Insights -->
    <div class="col-xl-4">
        <!-- Brand Distribution -->
        <div class="bg-white rounded-3 shadow-sm p-4 mb-4">
            <h5 class="mb-4">
                <i class="fas fa-chart-donut text-success me-2"></i>
                Brand Distribution
            </h5>
            
            @if($campaign->influencerRates->count() > 0)
                @php
                    $brandStats = $campaign->influencerRates->groupBy('brand_id')->map(function($rates) {
                        return [
                            'brand' => $rates->first()->brand,
                            'count' => $rates->count(),
                            'total' => $rates->sum('total_amount')
                        ];
                    })->sortByDesc('total');
                @endphp
                
                @foreach($brandStats->take(5) as $stat)
                <div class="d-flex justify-content-between align-items-center mb-3 p-3" style="background: #f0fdf4; border-radius: 0.5rem;">
                    <div class="d-flex align-items-center">
                        <div class="user-avatar me-3" style="width: 30px; height: 30px; background: linear-gradient(135deg, #10b981, #059669);">
                            {{ substr($stat['brand']->name, 0, 1) }}
                        </div>
                        <div>
                            <div class="fw-semibold">{{ $stat['brand']->name }}</div>
                            <small class="text-muted">{{ $stat['count'] }} influencers</small>
                        </div>
                    </div>
                    <div class="text-end">
                        <div class="fw-bold text-success"><strong>৳</strong>{{ number_format($stat['total'], 0) }}</div>
                    </div>
                </div>
                @endforeach
            @else
                <div class="text-center py-4">
                    <i class="fas fa-tags fa-3x text-muted mb-3"></i>
                    <p class="text-muted mb-0">No brand data available.</p>
                </div>
            @endif
        </div>

        <!-- Agency Distribution -->
        <div class="bg-white rounded-3 shadow-sm p-4 mb-4">
            <h5 class="mb-4">
                <i class="fas fa-handshake text-purple me-2" style="color: #8b5cf6;"></i>
                Agency Distribution
            </h5>
            
            @if($campaign->influencerRates->count() > 0)
                @php
                    $agencyStats = $campaign->influencerRates->groupBy('agency_id')->map(function($rates) {
                        return [
                            'agency' => $rates->first()->agency,
                            'count' => $rates->count(),
                            'total' => $rates->sum('total_amount')
                        ];
                    })->sortByDesc('total');
                @endphp
                
                @foreach($agencyStats->take(5) as $stat)
                <div class="d-flex justify-content-between align-items-center mb-3 p-3" style="background: #f8f4ff; border-radius: 0.5rem;">
                    <div class="d-flex align-items-center">
                        <div class="user-avatar me-3" style="width: 30px; height: 30px; background: linear-gradient(135deg, #8b5cf6, #a855f7);">
                            {{ substr($stat['agency']->name, 0, 1) }}
                        </div>
                        <div>
                            <div class="fw-semibold">{{ $stat['agency']->name }}</div>
                            <small class="text-muted">{{ $stat['count'] }} influencers</small>
                        </div>
                    </div>
                    <div class="text-end">
                        <div class="fw-bold" style="color: #8b5cf6;"><strong>৳</strong>{{ number_format($stat['total'], 0) }}</div>
                    </div>
                </div>
                @endforeach
            @else
                <div class="text-center py-4">
                    <i class="fas fa-handshake fa-3x text-muted mb-3"></i>
                    <p class="text-muted mb-0">No agency data available.</p>
                </div>
            @endif
        </div>

        <!-- Recent Activity -->
        <div class="bg-white rounded-3 shadow-sm p-4">
            <h5 class="mb-4">
                <i class="fas fa-clock text-info me-2"></i>
                Recent Activity
            </h5>
            
            @if($campaign->influencerRates->count() > 0)
                @foreach($campaign->influencerRates->sortByDesc('created_at')->take(5) as $recentRate)
                <div class="d-flex align-items-start mb-3 p-3" style="background: #f8fafc; border-radius: 0.5rem;">
                    <div class="user-avatar me-3" style="width: 30px; height: 30px; background: linear-gradient(135deg, #6366f1, #8b5cf6); font-size: 0.8rem;">
                        <i class="fas fa-plus"></i>
                    </div>
                    <div class="flex-grow-1">
                        <div class="fw-semibold mb-1">Influencer Added</div>
                        <div class="small text-muted mb-1">{{ $recentRate->influencer->name }}</div>
                        <div class="d-flex justify-content-between align-items-center">
                            <small class="text-muted">{{ $recentRate->created_at->diffForHumans() }}</small>
                            <span class="badge bg-success"><strong>৳</strong>{{ number_format($recentRate->total_amount, 0) }}</span>
                        </div>
                    </div>
                </div>
                @endforeach
            @else
                <div class="text-center py-4">
                    <i class="fas fa-clock fa-2x text-muted mb-3"></i>
                    <p class="text-muted mb-0">No recent activity.</p>
                </div>
            @endif
        </div>
    </div>
</div>

<!-- Campaign Performance by Business Unit -->
@if($campaign->influencerRates->count() > 0)
<div class="bg-white rounded-3 shadow-sm p-4 mt-4">
    <h5 class="mb-4">
        <i class="fas fa-chart-bar text-primary me-2"></i>
        Campaign Performance by Business Unit
    </h5>
    
    <div class="table-responsive">
        <table class="table table-hover">
            <thead class="table-light">
                <tr>
                    <th class="border-0 fw-semibold">Business Unit</th>
                    <th class="border-0 fw-semibold">Influencers</th>
                    <th class="border-0 fw-semibold">Brands</th>
                    <th class="border-0 fw-semibold">Total Budget</th>
                    <th class="border-0 fw-semibold">Avg. Rate</th>
                </tr>
            </thead>
            <tbody>
                @php
                    $buStats = $campaign->influencerRates->groupBy('business_unit_id')->map(function($rates) {
                        return [
                            'business_unit' => $rates->first()->businessUnit,
                            'influencer_count' => $rates->count(),
                            'brand_count' => $rates->pluck('brand_id')->unique()->count(),
                            'total_budget' => $rates->sum('total_amount'),
                            'avg_rate' => $rates->avg('total_amount')
                        ];
                    })->sortByDesc('total_budget');
                @endphp
                
                @foreach($buStats as $stat)
                <tr>
                    <td>
                        <div class="d-flex align-items-center">
                            <div class="user-avatar me-3" style="width: 35px; height: 35px; background: linear-gradient(135deg, #6366f1, #8b5cf6);">
                                {{ substr($stat['business_unit']->name, 0, 1) }}
                            </div>
                            <span class="fw-semibold">{{ $stat['business_unit']->name }}</span>
                        </div>
                    </td>
                    <td>
                        <span class="badge bg-primary">{{ $stat['influencer_count'] }}</span>
                    </td>
                    <td>{{ $stat['brand_count'] }}</td>
                    <td>
                        <span class="fw-bold text-success"><strong>৳</strong>{{ number_format($stat['total_budget'], 2) }}</span>
                    </td>
                    <td><strong>৳</strong>{{ number_format($stat['avg_rate'], 2) }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endif

<!-- Campaign Information -->
<div class="bg-white rounded-3 shadow-sm p-4 mt-4">
    <h5 class="mb-4">
        <i class="fas fa-info-circle text-secondary me-2"></i>
        Campaign Information
    </h5>
    
    <div class="row g-4">
        <div class="col-md-4">
            <div class="border rounded-3 p-3">
                <div class="d-flex align-items-center mb-2">
                    <i class="fas fa-calendar-plus text-primary me-2"></i>
                    <strong>Created Date</strong>
                </div>
                <p class="mb-0 text-muted">{{ $campaign->created_at->format('F d, Y \a\t h:i A') }}</p>
                <small class="text-muted">{{ $campaign->created_at->diffForHumans() }}</small>
            </div>
        </div>
        
        <div class="col-md-4">
            <div class="border rounded-3 p-3">
                <div class="d-flex align-items-center mb-2">
                    <i class="fas fa-edit text-success me-2"></i>
                    <strong>Last Updated</strong>
                </div>
                <p class="mb-0 text-muted">{{ $campaign->updated_at->format('F d, Y \a\t h:i A') }}</p>
                <small class="text-muted">{{ $campaign->updated_at->diffForHumans() }}</small>
            </div>
        </div>
        
        <div class="col-md-4">
            <div class="border rounded-3 p-3">
                <div class="d-flex align-items-center mb-2">
                    <i class="fas fa-hashtag text-info me-2"></i>
                    <strong>Campaign ID</strong>
                </div>
                <p class="mb-0 text-muted">#{{ $campaign->id }}</p>
                <small class="text-muted">Unique identifier</small>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
.badge {
    font-size: 0.8rem;
    font-weight: 500;
}

.table th {
    font-weight: 600;
}

.user-avatar {
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 50%;
    color: white;
    font-weight: 600;
}

.stat-card {
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.stat-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(0,0,0,0.15);
}
</style>
@endpush