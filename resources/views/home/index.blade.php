@extends('home.home')

@section('title', 'Influencer Master Dashboard')
@section('page-title', 'Dashboard Overview')

@section('content')
<div class="row g-4">
    <!-- Stats Cards -->
    <div class="col-xl-4 col-md-6">
        <div class="stat-card warning">
            <div class="stat-icon">
                <i class="fas fa-users"></i>
            </div>
            <div class="stat-number text-warning">{{ $stats['influencers'] ?? 0 }}</div>
            <div class="stat-label">Influencers Associated</div>
        </div>
    </div>
    {{-- <div class="col-xl-3 col-md-6">
        <div class="stat-card primary">
            <div class="stat-icon">
                <i class="fas fa-building"></i>
            </div>
            <div class="stat-number text-primary">{{ $stats['business_units'] ?? 0 }}</div>
            <div class="stat-label">Business Units</div>
        </div>
    </div> --}}
    <div class="col-xl-4 col-md-6">
        <div class="stat-card info">
            <div class="stat-icon">
                <i class="fas fa-bullhorn"></i>
            </div>
            <div class="stat-number text-info">{{ $stats['campaigns'] ?? 0 }}</div>
            <div class="stat-label"> Campaigns</div>
        </div>
    </div>


    <div class="col-xl-4 col-md-6">
        <div class="stat-card success">
            <div class="stat-icon">
                <i class="fas fa-tags"></i>
            </div>
            <div class="stat-number text-success">{{ $stats['brands'] ?? 0 }}</div>
            <div class="stat-label">Brands</div>
        </div>
    </div>
</div>

<!-- Revenue and Performance Row -->
<div class="row g-4 mt-4">
    <div class="col-xl-6">
        <div class="stat-card danger">
            <div class="stat-icon">
                {{-- <i class="fas fa-dollar-sign"></i> --}}
            </div>
            <div class="stat-number text-danger"><strong>৳</strong>{{ number_format($stats['total_budget'] ?? 0, 0) }}</div>
            <div class="stat-label">Total Spent on Influencer Campaigns</div>
        </div>
    </div>

    <div class="col-xl-6">
        <div class="stat-card" style="border-left-color: #8b5cf6;">
            <div class="stat-icon">
                <i class="fas fa-handshake"></i>
            </div>
            <div class="stat-number" style="color: #8b5cf6;">{{ $stats['agencies'] ?? 0 }}</div>
            <div class="stat-label">Partner Agencies Involved</div>
        </div>
    </div>
</div>

<!-- Content Performance Row -->
<div class="row g-4 mt-1">
    <div class="col-xl-4 col-md-4">
        <div class="stat-card info">
            <div class="stat-icon"><i class="fas fa-eye"></i></div>
            <div class="stat-number text-info">{{ number_format($stats['total_views'] ?? 0) }}</div>
            <div class="stat-label">Total Content Views</div>
        </div>
    </div>
    <div class="col-xl-4 col-md-4">
        <div class="stat-card danger">
            <div class="stat-icon"><i class="fas fa-heart"></i></div>
            <div class="stat-number text-danger">{{ number_format($stats['total_engagement'] ?? 0) }}</div>
            <div class="stat-label">Total Engagement</div>
        </div>
    </div>
    <div class="col-xl-4 col-md-4">
        <div class="stat-card success">
            <div class="stat-icon"><i class="fas fa-photo-video"></i></div>
            <div class="stat-number text-success">{{ number_format($stats['published_content'] ?? 0) }}</div>
            <div class="stat-label">Published Content Pieces</div>
        </div>
    </div>
</div>

<!-- Quick Actions Section -->
<div class="quick-actions">
    <h4 class="mb-4">
        <i class="fas fa-bolt text-warning me-2"></i>
        Quick Actions
    </h4>
    
    <div class="row g-3">
        <div class="col-md-4">
            <a href="{{ route('influencer-rates.create') }}" class="action-btn w-100 justify-content-center">
                <i class="fas fa-plus"></i>
                Add Influencer Budget 
            </a>
        </div>
        
        <div class="col-md-4">
            <a href="{{ route('campaigns.create') }}" class="action-btn w-100 justify-content-center" style="background: linear-gradient(135deg, #10b981, #059669);">
                <i class="fas fa-bullhorn"></i>
                Create Campaign
            </a>
        </div>
        
        <div class="col-md-4">
            <a href="{{ route('influencers.create') }}" class="action-btn w-100 justify-content-center" style="background: linear-gradient(135deg, #f59e0b, #d97706);">
                <i class="fas fa-user-plus"></i>
                Add Influencer
            </a>
        </div>
    </div>
</div>

<!-- Recent Activities Section -->
<div class="row g-4 mt-4">
    <div class="col-xl-8">
        <div style="background: white; border-radius: 1rem; padding: 1.5rem; box-shadow: 0 4px 6px rgba(0,0,0,0.1);">
            <h5 class="mb-4">
                <i class="fas fa-clock text-info me-2"></i>
                Recent Influencer Rates
            </h5>
            
            @if(isset($recentRates) && $recentRates->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Influencer</th>
                                <th>Campaign</th>
                                <th>Brand</th>
                                <th>Amount</th>
                                <th>Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($recentRates as $rate)
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="user-avatar me-2" style="width: 30px; height: 30px; font-size: 0.8rem;">
                                            {{ substr($rate->influencer->name, 0, 1) }}
                                        </div>
                                        {{ $rate->influencer->name }}
                                    </div>
                                </td>
                                <td>{{ $rate->campaign->name }}</td>
                                <td>
                                    <span class="badge" style="background: linear-gradient(135deg, #6366f1, #8b5cf6); color: white;">
                                        {{ $rate->brand->name }}
                                    </span>
                                </td>
                                <td>
                                    <strong class="text-success"><strong>৳</strong>{{ number_format($rate->total_amount, 2) }}</strong>
                                </td>
                                <td>{{ $rate->created_at->format('M d, Y') }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="text-center py-4">
                    <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                    <p class="text-muted">No recent influencer rates found.</p>
                    <a href="{{ route('influencer-rates.create') }}" class="action-btn">
                        <i class="fas fa-plus me-2"></i>Add First Rate
                    </a>
                </div>
            @endif
        </div>
    </div>

    <div class="col-xl-4">
        <div style="background: white; border-radius: 1rem; padding: 1.5rem; box-shadow: 0 4px 6px rgba(0,0,0,0.1);">
            <h5 class="mb-4">
                <i class="fas fa-chart-pie text-success me-2"></i>
                Top Performing Campaigns
            </h5>
            
            @if(isset($topCampaigns) && $topCampaigns->count() > 0)
                @foreach($topCampaigns as $campaign)
                    <div class="d-flex justify-content-between align-items-center mb-3 p-3" style="background: #f8fafc; border-radius: 0.5rem;">
                        <div>
                            <div class="fw-semibold">{{ $campaign->name }}</div>
                            <small class="text-muted">{{ $campaign->influencer_rates_count }} influencers</small>
                        </div>
                        <div class="text-end">
                            <div class="fw-bold text-success"><strong>৳</strong>{{ number_format($campaign->total_budget, 2) }}</div>
                        </div>
                    </div>
                @endforeach
            @else
                <div class="text-center py-4">
                    <i class="fas fa-chart-line fa-2x text-muted mb-3"></i>
                    <p class="text-muted mb-3">No campaigns found.</p>
                    <a href="{{ route('campaigns.create') }}" class="btn btn-sm btn-outline-primary">
                        Create First Campaign
                    </a>
                </div>
            @endif
        </div>
    </div>
</div>

<!-- Welcome Message for New Users -->
@if(($stats['business_units'] ?? 0) == 0)
<div class="mt-5">
    <div class="alert" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; border: none;">
        <h4 class="alert-heading">
            <i class="fas fa-rocket me-2"></i>
            Welcome to Influence Hub!
        </h4>
        <p class="mb-4">Get started by setting up your business structure:</p>
        <div class="d-flex gap-3 flex-wrap">
            <a href="{{ route('business-units.create') }}" class="btn btn-light btn-sm">
                <i class="fas fa-building me-1"></i> Add Business Unit
            </a>
            <a href="{{ route('brands.create') }}" class="btn btn-light btn-sm">
                <i class="fas fa-tags me-1"></i> Add Brand
            </a>
            <a href="{{ route('agencies.create') }}" class="btn btn-light btn-sm">
                <i class="fas fa-handshake me-1"></i> Add Agency
            </a>
        </div>
    </div>
</div>
@endif
@endsection

@push('scripts')
<script>
    // Add some interactivity
    document.addEventListener('DOMContentLoaded', function() {
        // Animate stat cards on load
        const statCards = document.querySelectorAll('.stat-card');
        statCards.forEach((card, index) => {
            setTimeout(() => {
                card.style.opacity = '0';
                card.style.transform = 'translateY(20px)';
                card.style.transition = 'all 0.5s ease';
                
                setTimeout(() => {
                    card.style.opacity = '1';
                    card.style.transform = 'translateY(0)';
                }, 100);
            }, index * 100);
        });
    });
</script>
@endpush