{{-- File: resources/views/campaigns/index.blade.php --}}
@extends('home.home')

@section('title', 'Campaigns - Influence Hub')
@section('page-title', 'Campaigns')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="mb-1">Marketing Campaigns</h4>
        <p class="text-muted mb-0">Manage your influencer marketing campaigns and track performance</p>
    </div>
    <a href="{{ route('campaigns.create') }}" class="action-btn">
        <i class="fas fa-plus me-2"></i>Create New Campaign
    </a>
</div>

<!-- Stats Row -->
<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="stat-card primary">
            <div class="stat-icon">
                <i class="fas fa-bullhorn"></i>
            </div>
            <div class="stat-number text-primary">{{ $campaigns->total() }}</div>
            <div class="stat-label">Total Campaigns</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card success">
            <div class="stat-icon">
                <i class="fas fa-chart-line"></i>
            </div>
            <div class="stat-number text-success">{{ $campaigns->where('influencer_rates_count', '>', 0)->count() }}</div>
            <div class="stat-label">Active Campaigns</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card warning">
            <div class="stat-icon">
                <i class="fas fa-users"></i>
            </div>
            <div class="stat-number text-warning">{{ $campaigns->sum('influencer_rates_count') }}</div>
            <div class="stat-label">Total Influencers</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card info">
            <div class="stat-icon">
                <i class="fas fa-dollar-sign"></i>
            </div>
            <div class="stat-number text-info"><strong>৳</strong>{{ number_format($campaigns->sum('total_budget'), 0) }}</div>
            <div class="stat-label">Total Budget</div>
        </div>
    </div>
</div>

<div class="bg-white rounded-3 shadow-sm">
    <div class="p-4 border-bottom">
        <div class="row align-items-center">
            <div class="col-md-6">
                <h5 class="mb-0">
                    <i class="fas fa-bullhorn text-primary me-2"></i>
                    All Campaigns
                </h5>
            </div>
            <div class="col-md-6 text-end">
                <form method="GET" action="{{ route('campaigns.index') }}" class="input-group" style="max-width: 360px; margin-left: auto;">
                    <span class="input-group-text">
                        <i class="fas fa-search"></i>
                    </span>
                    <input type="text" name="search" value="{{ request('search') }}" class="form-control" placeholder="Search campaigns..." id="searchCampaigns">
                    <button type="submit" class="btn btn-primary">Search</button>
                    @if(request('search'))
                        <a href="{{ route('campaigns.index') }}" class="btn btn-outline-secondary">Clear</a>
                    @endif
                </form>
            </div>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th class="border-0 fw-semibold">#</th>
                    <th class="border-0 fw-semibold">Campaign Name</th>
                    <th class="border-0 fw-semibold">Influencers</th>
                    <th class="border-0 fw-semibold">Brands</th>
                    <th class="border-0 fw-semibold">Total Budget</th>
                    <th class="border-0 fw-semibold">Avg Rate</th>
                    <th class="border-0 fw-semibold">Created Date</th>
                    <th class="border-0 fw-semibold">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($campaigns as $campaign)
                <tr>
                    <td>{{ $loop->iteration + ($campaigns->currentPage() - 1) * $campaigns->perPage() }}</td>
                    <td>
                        <div class="d-flex align-items-center">
                            <div class="user-avatar me-3" style="background: linear-gradient(135deg, #6366f1, #8b5cf6); width: 40px; height: 40px;">
                                {{ substr($campaign->name, 0, 1) }}
                            </div>
                            <div>
                                <div class="fw-semibold">{{ $campaign->name }}</div>
                                {{-- <small class="text-muted">Marketing Campaign</small> --}}
                            </div>
                        </div>
                    </td>
                    <td>
                        @if($campaign->influencerRates->count() > 0)
                            <div class="d-flex align-items-center">
                                <span class="fw-bold me-2">{{ $campaign->influencerRates->count() }}</span>
                                <div class="d-flex" style="margin-left: -5px;">
                                    {{-- @foreach($campaign->influencerRates->take(3) as $rate)
                                        <div class="user-avatar" style="width: 25px; height: 25px; font-size: 0.7rem; background: linear-gradient(135deg, #f59e0b, #d97706); margin-left: -5px; border: 2px solid white;">
                                            {{ substr($rate->influencer->name, 0, 1) }}
                                        </div>
                                    @endforeach --}}
                                    @if($campaign->influencerRates->count() > 3)
                                        <div class="user-avatar" style="width: 25px; height: 25px; font-size: 0.6rem; background: #6b7280; margin-left: -5px; border: 2px solid white;">
                                            +{{ $campaign->influencerRates->count() - 3 }}
                                        </div>
                                    @endif
                                </div>
                            </div>
                        @else
                            <span class="text-muted">No influencers</span>
                        @endif
                    </td>
                    <td>
                        @if($campaign->influencerRates->count() > 0)
                            @php
                                $uniqueBrands = $campaign->influencerRates->pluck('brand')->unique('id');
                            @endphp
                            <div class="d-flex flex-wrap gap-1">
                                @foreach($uniqueBrands->take(2) as $brand)
                                    <span class="badge" style="background: linear-gradient(135deg, #10b981, #059669); color: white; font-size: 0.75rem;">
                                        {{ $brand->name }}
                                    </span>
                                @endforeach
                                @if($uniqueBrands->count() > 2)
                                    <span class="badge bg-secondary">+{{ $uniqueBrands->count() - 2 }} more</span>
                                @endif
                            </div>
                        @else
                            <span class="text-muted">No brands</span>
                        @endif
                    </td>
                    <td>
                        @if($campaign->influencerRates->sum('total_amount') > 0)
                            <span class="fw-bold text-success">
                                <strong>৳</strong>{{ number_format($campaign->influencerRates->sum('total_amount'), 2) }}
                            </span>
                        @else
                            <span class="text-muted"><strong>৳</strong>0.00</span>
                        @endif
                    </td>
                    <td>
                        @if($campaign->influencerRates->count() > 0)
                            <span class="text-info">
                                <strong>৳</strong>{{ number_format($campaign->influencerRates->avg('total_amount'), 0) }}
                            </span>
                        @else
                            <span class="text-muted"><strong>৳</strong>0</span>
                        @endif
                    </td>
                    <td>
                        <span class="text-muted">{{ $campaign->created_at->format('M d, Y') }}</span>
                        <br>
                        <small class="text-muted">{{ $campaign->created_at->diffForHumans() }}</small>
                    </td>
                    <td>
                        <div class="dropdown">
                            <button class="btn btn-sm btn-outline-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown">
                                <i class="fas fa-cog me-1"></i>Actions
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li>
                                    <a class="dropdown-item" href="{{ route('campaigns.show', $campaign) }}">
                                        <i class="fas fa-eye me-2 text-info"></i>View Details
                                    </a>
                                </li>
                                <li>
                                    <a class="dropdown-item" href="{{ route('campaigns.edit', $campaign) }}">
                                        <i class="fas fa-edit me-2 text-warning"></i>Edit Campaign
                                    </a>
                                </li>
                                <li>
                                    <a class="dropdown-item" href="{{ route('influencer-rates.create') }}?campaign={{ $campaign->id }}">
                                        <i class="fas fa-plus me-2 text-success"></i>Add Influencer
                                    </a>
                                </li>
                                @if($campaign->influencerRates->count() > 0)
                                <li>
                                    <a class="dropdown-item" href="{{ route('influencer-rates.filter.campaign', $campaign) }}">
                                        <i class="fas fa-chart-line me-2 text-primary"></i>View Performance
                                    </a>
                                </li>
                                @endif
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <form action="{{ route('campaigns.destroy', $campaign) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this campaign? This will also remove all associated influencer data.')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="dropdown-item text-danger">
                                            <i class="fas fa-trash me-2"></i>Delete Campaign
                                        </button>
                                    </form>
                                </li>
                            </ul>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" class="text-center py-5">
                        <div class="py-4">
                            <i class="fas fa-bullhorn fa-4x text-muted mb-3" style="opacity: 0.3;"></i>
                            <h5 class="text-muted mb-3">No Campaigns Found</h5>
                            <p class="text-muted mb-4">Start your influencer marketing journey by creating your first campaign.</p>
                            <a href="{{ route('campaigns.create') }}" class="action-btn">
                                <i class="fas fa-plus me-2"></i>Create First Campaign
                            </a>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    
    @if($campaigns->hasPages())
    <div class="px-4 py-3 border-top">
        <div class="d-flex justify-content-between align-items-center">
            <div class="text-muted">
                Showing {{ $campaigns->firstItem() }} to {{ $campaigns->lastItem() }} of {{ $campaigns->total() }} campaigns
            </div>
            <div>
                {{ $campaigns->onEachSide(1)->links('pagination::bootstrap-5') }}

            </div>
        </div>
    </div>
    @endif
</div>

<!-- Quick Insights -->
@if($campaigns->count() > 0)
<div class="row g-4 mt-4">
    <div class="col-xl-6">
        <div class="bg-white rounded-3 shadow-sm p-4">
            <h5 class="mb-4">
                <i class="fas fa-trophy text-warning me-2"></i>
                Top Performing Campaigns
            </h5>
            
            @foreach($campaigns->sortByDesc(function($campaign) {
                return $campaign->influencerRates->sum('total_amount');
            })->take(5) as $topCampaign)
                @if($topCampaign->influencerRates->sum('total_amount') > 0)
                <div class="d-flex justify-content-between align-items-center mb-3 p-3" style="background: #f0f9ff; border-radius: 0.5rem;">
                    <div class="d-flex align-items-center">
                        <div class="user-avatar me-3" style="width: 35px; height: 35px; background: linear-gradient(135deg, #6366f1, #8b5cf6);">
                            {{ substr($topCampaign->name, 0, 1) }}
                        </div>
                        <div>
                            <div class="fw-semibold">{{ $topCampaign->name }}</div>
                            <small class="text-muted">{{ $topCampaign->influencerRates->count() }} influencers</small>
                        </div>
                    </div>
                    <div class="text-end">
                        <div class="fw-bold text-success"><strong>৳</strong>{{ number_format($topCampaign->influencerRates->sum('total_amount'), 0) }}</div>
                        <small class="text-muted">total budget</small>
                    </div>
                </div>
                @endif
            @endforeach
            
            @if($campaigns->filter(function($campaign) {
                return $campaign->influencerRates->sum('total_amount') > 0;
            })->count() == 0)
            <div class="text-center py-4">
                <i class="fas fa-chart-line fa-2x text-muted mb-3"></i>
                <p class="text-muted mb-0">No campaign performance data yet.</p>
            </div>
            @endif
        </div>
    </div>

    <div class="col-xl-6">
        <div class="bg-white rounded-3 shadow-sm p-4">
            <h5 class="mb-4">
                <i class="fas fa-calendar text-info me-2"></i>
                Recent Campaigns
            </h5>
            
            @foreach($campaigns->sortByDesc('created_at')->take(5) as $recentCampaign)
            <div class="d-flex justify-content-between align-items-center mb-3 p-3" style="background: #fef3c7; border-radius: 0.5rem;">
                <div class="d-flex align-items-center">
                    <div class="user-avatar me-3" style="width: 35px; height: 35px; background: linear-gradient(135deg, #f59e0b, #d97706);">
                        <i class="fas fa-bullhorn fa-sm"></i>
                    </div>
                    <div>
                        <div class="fw-semibold">{{ $recentCampaign->name }}</div>
                        <small class="text-muted">
                            Created {{ $recentCampaign->created_at->diffForHumans() }}
                        </small>
                    </div>
                </div>
                <div class="text-end">
                    <span class="badge bg-{{ $recentCampaign->influencerRates->count() > 0 ? 'success' : 'secondary' }}">
                        {{ $recentCampaign->influencerRates->count() }} influencers
                    </span>
                </div>
            </div>
            @endforeach
            
            @if($campaigns->count() == 0)
            <div class="text-center py-4">
                <i class="fas fa-calendar-alt fa-2x text-muted mb-3"></i>
                <p class="text-muted mb-0">No campaigns created yet.</p>
            </div>
            @endif
        </div>
    </div>
</div>
@endif

<!-- Campaign Statistics Summary -->
@if($campaigns->count() > 0)
<div class="bg-white rounded-3 shadow-sm p-4 mt-4">
    <h5 class="mb-4">
        <i class="fas fa-chart-bar text-primary me-2"></i>
        Campaign Statistics Summary
    </h5>
    
    <div class="row g-4">
        <div class="col-md-3">
            <div class="text-center p-3" style="background: #f0f9ff; border-radius: 0.75rem;">
                <div class="fw-bold text-primary fs-4">{{ $campaigns->where('influencerRates', '!=', null)->count() }}</div>
                <div class="small text-muted">Campaigns with Influencers</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="text-center p-3" style="background: #f0fdf4; border-radius: 0.75rem;">
                <div class="fw-bold text-success fs-4">
                    @if($campaigns->sum(function($campaign) { return $campaign->influencerRates->count(); }) > 0)
                        <strong>৳</strong>{{ number_format($campaigns->sum(function($campaign) { return $campaign->influencerRates->avg('total_amount') ?: 0; }) / max($campaigns->count(), 1), 0) }}
                    @else
                        $0
                    @endif
                </div>
                <div class="small text-muted">Avg Campaign Value</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="text-center p-3" style="background: #fef3c7; border-radius: 0.75rem;">
                <div class="fw-bold text-warning fs-4">
                    {{ $campaigns->sum(function($campaign) { 
                        return $campaign->influencerRates->pluck('brand_id')->unique()->count(); 
                    }) }}
                </div>
                <div class="small text-muted">Total Brand Connections</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="text-center p-3" style="background: #f3f4f6; border-radius: 0.75rem;">
                <div class="fw-bold text-secondary fs-4">
                    {{ $campaigns->sum(function($campaign) { 
                        return $campaign->influencerRates->pluck('agency_id')->unique()->count(); 
                    }) }}
                </div>
                <div class="small text-muted">Agency Partnerships</div>
            </div>
        </div>
    </div>
</div>
@endif
@endsection

@push('scripts')
<script>
$(document).ready(function() {
    // Search functionality
    $('#searchCampaigns').on('keyup', function() {
        const value = $(this).val().toLowerCase();
        $('tbody tr').filter(function() {
            $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1)
        });
    });

    // Add animation to stat cards
    $('.stat-card').each(function(index) {
        $(this).css({
            'opacity': '0',
            'transform': 'translateY(20px)'
        }).delay(index * 100).animate({
            'opacity': '1'
        }, 500).css('transform', 'translateY(0)');
    });

    // Smooth scroll for better UX
    $('.table').on('click', 'a', function(e) {
        if ($(this).attr('href').includes('#')) {
            e.preventDefault();
            const target = $($(this).attr('href'));
            if (target.length) {
                $('html, body').animate({
                    scrollTop: target.offset().top - 100
                }, 500);
            }
        }
    });
});
</script>
@endpush

@push('styles')
<style>
.user-avatar {
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 50%;
    color: white;
    font-weight: 600;
    font-size: 0.875rem;
}

.table th {
    font-weight: 600;
    color: #374151;
}

.badge {
    font-weight: 500;
}

.stat-card {
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.stat-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(0,0,0,0.15);
}

.dropdown-menu {
    border-radius: 0.75rem;
    border: none;
    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
}

.dropdown-item {
    padding: 0.5rem 1rem;
    transition: background-color 0.3s ease;
}

.dropdown-item:hover {
    background-color: #f8fafc;
}

.input-group-text {
    background: #f8fafc;
    border-color: #e2e8f0;
    color: #64748b;
}

.table-responsive {
    border-radius: 0.75rem;
}

.border-bottom {
    border-color: #e2e8f0 !important;
}
</style>
@endpush