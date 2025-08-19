{{-- File: resources/views/influencers/show.blade.php --}}
@extends('home.home')

@section('title', $influencer->name . ' - Influencers')
@section('page-title', 'Influencer Profile')

@section('content')
<!-- Influencer Header -->
<div class="bg-white rounded-3 shadow-sm p-4 mb-4">
    <div class="row align-items-center">
        <div class="col-md-8">
            <div class="d-flex align-items-center">
                <div class="user-avatar me-4" style="width: 60px; height: 60px; font-size: 1.5rem; background: linear-gradient(135deg, #f59e0b, #d97706);">
                    {{ substr($influencer->name, 0, 1) }}
                </div>
                <div>
                    <h3 class="mb-1">{{ $influencer->name }}</h3>
                    <p class="text-muted mb-2">Content Creator & Influencer</p>
                    <div class="d-flex gap-3">
                        <span class="badge bg-success">{{ $influencer->influencerRates->count() }} Active Campaigns</span>
                        <span class="badge" style="background: linear-gradient(135deg, #f59e0b, #d97706); color: white;">
                            <strong>৳</strong>{{ number_format($influencer->influencerRates->sum('total_amount'), 0) }} Total Earnings
                        </span>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4 text-md-end">
            <div class="d-flex flex-column flex-md-row gap-2">
                <a href="{{ route('influencers.edit', $influencer) }}" class="btn btn-outline-warning">
                    <i class="fas fa-edit me-2"></i>Edit Profile
                </a>
                <a href="{{ route('influencer-rates.create') }}?influencer={{ $influencer->id }}" class="action-btn" style="background: linear-gradient(135deg, #10b981, #059669);">
                    <i class="fas fa-plus me-2"></i>Add Campaign
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Stats Cards -->
<div class="row g-4 mb-4">
    <div class="col-xl-3 col-md-6">
        <div class="stat-card warning">
            <div class="stat-icon">
                <i class="fas fa-bullhorn"></i>
            </div>
            <div class="stat-number text-warning">{{ $influencer->influencerRates->count() }}</div>
            <div class="stat-label">Total Campaigns</div>
        </div>
    </div>
    
    <div class="col-xl-3 col-md-6">
        <div class="stat-card success">
            
            <div class="stat-number text-success"><strong>৳</strong>{{ number_format($influencer->influencerRates->sum('total_amount'), 0) }}</div>
            <div class="stat-label">Total Earnings</div>
        </div>
    </div>
    
    <div class="col-xl-3 col-md-6">
        <div class="stat-card info">
            
            <div class="stat-number text-info">{{ $influencer->influencerRates->pluck('brand_id')->unique()->count() }}</div>
            <div class="stat-label">Brands Worked With</div>
        </div>
    </div>
    
    <div class="col-xl-3 col-md-6">
        <div class="stat-card primary">
            
            <div class="stat-number text-primary">
                @if($influencer->influencerRates->count() > 0)
                    <strong>৳</strong>{{ number_format($influencer->influencerRates->avg('total_amount'), 0) }}
                @else
                    <strong>৳</strong>0
                @endif
            </div>
            <div class="stat-label">Avg Campaign Value</div>
        </div>
    </div>
</div>

<div class="row g-4">
    <!-- Campaign History -->
    <div class="col-xl-8">
        <div class="bg-white rounded-3 shadow-sm p-4">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h5 class="mb-0">
                    <i class="fas fa-history text-info me-2"></i>
                    Campaign History
                </h5>
                {{-- @if($influencer->influencerRates->count() > 0)
                <a href="{{ route('influencer-rates.filter.influencer', $influencer) }}" class="btn btn-sm btn-outline-primary">
                    <i class="fas fa-external-link-alt me-1"></i>View All
                </a>
                @endif --}}
            </div>
            
            @if($influencer->influencerRates->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="border-0 fw-semibold">Campaign</th>
                                <th class="border-0 fw-semibold">Brand</th>
                                <th class="border-0 fw-semibold">Agency</th>
                                <th class="border-0 fw-semibold">Amount</th>
                                <th class="border-0 fw-semibold">Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($influencer->influencerRates->sortByDesc('created_at')->take(10) as $rate)
                            <tr>
                                <td>
                                    <div class="fw-semibold">{{ $rate->campaign->name }}</div>
                                    <small class="text-muted">{{ Str::limit($rate->content_overview, 40) }}</small>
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
                                    <span class="text-muted">{{ $rate->created_at->format('M d, Y') }}</span>
                                    <br>
                                    <small class="text-muted">{{ $rate->created_at->diffForHumans() }}</small>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                
                @if($influencer->influencerRates->count() > 10)
                    <div class="text-center mt-3 pt-3 border-top">
                        <small class="text-muted">Showing 10 of {{ $influencer->influencerRates->count() }} campaigns</small>
                    </div>
                @endif
            @else
                <div class="text-center py-5">
                    <i class="fas fa-bullhorn fa-4x text-muted mb-3" style="opacity: 0.3;"></i>
                    <h6 class="text-muted mb-3">No Campaign History</h6>
                    <p class="text-muted mb-4">This influencer hasn't participated in any campaigns yet.</p>
                    <a href="{{ route('influencer-rates.create') }}?influencer={{ $influencer->id }}" class="btn btn-primary">
                        <i class="fas fa-plus me-2"></i>Create First Campaign
                    </a>
                </div>
            @endif
        </div>
    </div>

    <!-- Performance Insights -->
    <div class="col-xl-4">
        <div class="bg-white rounded-3 shadow-sm p-4 mb-4">
            <h5 class="mb-4">
                <i class="fas fa-chart-pie text-warning me-2"></i>
                Brand Partnerships
            </h5>
            
            @if($influencer->influencerRates->count() > 0)
                @php
                    $brandStats = $influencer->influencerRates->groupBy('brand_id')->map(function($rates) {
                        return [
                            'brand' => $rates->first()->brand,
                            'campaigns' => $rates->count(),
                            'total' => $rates->sum('total_amount')
                        ];
                    })->sortByDesc('total');
                @endphp
                
                @foreach($brandStats->take(5) as $stat)
                <div class="d-flex justify-content-between align-items-center mb-3 p-3" style="background: #f0fdf4; border-radius: 0.5rem;">
                    <div class="d-flex align-items-center">
                        <div class="user-avatar me-3" style="width: 35px; height: 35px; background: linear-gradient(135deg, #10b981, #059669);">
                            {{ substr($stat['brand']->name, 0, 1) }}
                        </div>
                        <div>
                            <div class="fw-semibold">{{ $stat['brand']->name }}</div>
                            <small class="text-muted">{{ $stat['campaigns'] }} campaigns</small>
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
                    <p class="text-muted mb-3">No brand partnerships yet.</p>
                    <small class="text-muted">Campaigns will appear here once created.</small>
                </div>
            @endif
        </div>

        <!-- Recent Activity -->
        <div class="bg-white rounded-3 shadow-sm p-4">
            <h5 class="mb-4">
                <i class="fas fa-clock text-info me-2"></i>
                Recent Activity
            </h5>
            
            @if($influencer->influencerRates->count() > 0)
                @foreach($influencer->influencerRates->sortByDesc('created_at')->take(5) as $recentRate)
                <div class="d-flex align-items-start mb-3 p-3" style="background: #f8fafc; border-radius: 0.5rem;">
                    <div class="user-avatar me-3" style="width: 30px; height: 30px; background: linear-gradient(135deg, #6366f1, #8b5cf6); font-size: 0.8rem;">
                        <i class="fas fa-plus"></i>
                    </div>
                    <div class="flex-grow-1">
                        <div class="fw-semibold mb-1">New Campaign</div>
                        <div class="small text-muted mb-1">{{ $recentRate->campaign->name }}</div>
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

<!-- Earnings Timeline -->
@if($influencer->influencerRates->count() > 0)
<div class="bg-white rounded-3 shadow-sm p-4 mt-4">
    <h5 class="mb-4">
        <i class="fas fa-chart-area text-success me-2"></i>
        Monthly Earnings Overview
    </h5>
    
    @php
        $monthlyEarnings = $influencer->influencerRates
            ->groupBy(function($rate) {
                return $rate->created_at->format('Y-m');
            })
            ->map(function($rates, $month) {
                return [
                    'month' => \Carbon\Carbon::createFromFormat('Y-m', $month)->format('M Y'),
                    'total' => $rates->sum('total_amount'),
                    'campaigns' => $rates->count()
                ];
            })
            ->sortKeys()
            ->take(12);
    @endphp
    
    <div class="row g-3">
        @foreach($monthlyEarnings as $month => $data)
        <div class="col-md-3">
            <div class="text-center p-3" style="background: linear-gradient(135deg, #f0fdf4, #dcfce7); border-radius: 0.75rem;">
                <div class="fw-bold text-success"><strong>৳</strong>{{ number_format($data['total'], 0) }}</div>
                <div class="small text-muted">{{ $data['month'] }}</div>
                <div class="small text-muted">{{ $data['campaigns'] }} campaigns</div>
            </div>
        </div>
        @endforeach
    </div>
</div>
@endif

<!-- Influencer Information -->
<div class="bg-white rounded-3 shadow-sm p-4 mt-4">
    <h5 class="mb-4">
        <i class="fas fa-info-circle text-secondary me-2"></i>
        Profile Information
    </h5>
    
    <div class="row g-4">
        <div class="col-md-4">
            <div class="border rounded-3 p-3">
                <div class="d-flex align-items-center mb-2">
                    <i class="fas fa-calendar-plus text-primary me-2"></i>
                    <strong>Joined Date</strong>
                </div>
                <p class="mb-0 text-muted">{{ $influencer->created_at->format('F d, Y') }}</p>
                <small class="text-muted">{{ $influencer->created_at->diffForHumans() }}</small>
            </div>
        </div>
        
        <div class="col-md-4">
            <div class="border rounded-3 p-3">
                <div class="d-flex align-items-center mb-2">
                    <i class="fas fa-clock text-info me-2"></i>
                    <strong>Last Activity</strong>
                </div>
                @if($influencer->influencerRates->count() > 0)
                    <p class="mb-0 text-muted">{{ $influencer->influencerRates->sortByDesc('created_at')->first()->created_at->format('F d, Y') }}</p>
                    <small class="text-muted">{{ $influencer->influencerRates->sortByDesc('created_at')->first()->created_at->diffForHumans() }}</small>
                @else
                    <p class="mb-0 text-muted">No activity yet</p>
                @endif
            </div>
        </div>
        
        <div class="col-md-4">
            <div class="border rounded-3 p-3">
                <div class="d-flex align-items-center mb-2">
                    <i class="fas fa-star text-warning me-2"></i>
                    <strong>Performance Status</strong>
                </div>
                @php
                    $totalEarnings = $influencer->influencerRates->sum('total_amount');
                    $status = $totalEarnings > 10000 ? 'Top Performer' : ($totalEarnings > 5000 ? 'High Performer' : ($totalEarnings > 1000 ? 'Active' : 'New'));
                    $statusColor = $totalEarnings > 10000 ? 'success' : ($totalEarnings > 5000 ? 'warning' : ($totalEarnings > 1000 ? 'info' : 'secondary'));
                @endphp
                <span class="badge bg-{{ $statusColor }}">{{ $status }}</span>
                <p class="mb-0 text-muted mt-1">Based on total earnings</p>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
.badge {
    font-size: 0.8rem;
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
</style>
@endpush