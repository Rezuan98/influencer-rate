{{-- File: resources/views/agencies/show.blade.php --}}
@extends('home.home')

@section('title', $agency->name . ' - Agencies')
@section('page-title', 'Agency Details')

@section('content')
<!-- Agency Header -->
<div class="bg-white rounded-3 shadow-sm p-4 mb-4">
    <div class="row align-items-center">
        <div class="col-md-8">
            <div class="d-flex align-items-center">
                <div class="user-avatar me-4" style="width: 60px; height: 60px; font-size: 1.5rem; background: linear-gradient(135deg, #8b5cf6, #a855f7);">
                    {{ substr($agency->name, 0, 1) }}
                </div>
                <div>
                    <h3 class="mb-1">{{ $agency->name }}</h3>
                    <p class="text-muted mb-2">Marketing Agency Partner</p>
                    <div class="d-flex gap-3">
                        <span class="badge bg-success">{{ $agency->activeBrands->count() }} Active Brand Partnerships</span>
                        <span class="badge" style="background: linear-gradient(135deg, #6366f1, #8b5cf6); color: white;">
                            {{ $agency->influencerRates->count() }} Active Campaigns
                        </span>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4 text-md-end">
            <div class="d-flex flex-column flex-md-row gap-2">
                <a href="{{ route('agencies.edit', $agency) }}" class="btn btn-outline-primary">
                    <i class="fas fa-edit me-2"></i>Edit Agency
                </a>
                <a href="{{ route('agencies.index') }}" class="action-btn">
                    <i class="fas fa-arrow-left me-2"></i>Back to Agencies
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
                <i class="fas fa-tags"></i>
            </div>
            <div class="stat-number text-primary">{{ $agency->activeBrands->count() }}</div>
            <div class="stat-label"> Brand Partnerships</div>
        </div>
    </div>
    
    <div class="col-xl-3 col-md-6">
        <div class="stat-card success">
            <div class="stat-icon">
                <i class="fas fa-bullhorn"></i>
            </div>
            <div class="stat-number text-success">{{ $agency->influencerRates->count() }}</div>
            <div class="stat-label"> Campaigns</div>
        </div>
    </div>
    
    <div class="col-xl-3 col-md-6">
        <div class="stat-card warning">
            <div class="stat-icon">
                <i class="fas fa-users"></i>
            </div>
            <div class="stat-number text-warning">{{ $agency->influencerRates->pluck('influencer_id')->unique()->count() }}</div>
            <div class="stat-label">Unique Influencers</div>
        </div>
    </div>
    
    <div class="col-xl-3 col-md-6">
        <div class="stat-card danger">
            
            <div class="stat-number text-danger">৳{{ number_format($agency->influencerRates->sum('total_amount'), 0) }}</div>
            <div class="stat-label">Total Budget Managed</div>
        </div>
    </div>
</div>

<div class="row g-4">
    <!-- Active Brand Partnerships -->
    <div class="col-xl-6">
        <div class="bg-white rounded-3 shadow-sm p-4">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h5 class="mb-0">
                    <i class="fas fa-tags text-success me-2"></i>
                     Brand Partnerships
                </h5>
                <span class="badge bg-success">{{ $agency->activeBrands->count() }} brands</span>
            </div>
            
            @if($agency->activeBrands->count() > 0)
                <div class="row g-3">
                    @foreach($agency->activeBrands as $brand)
                        <div class="col-md-6">
                            <div class="card border-0" style="background: linear-gradient(135deg, #f0fdf4, #dcfce7);">
                                <div class="card-body p-3">
                                    <div class="d-flex align-items-center">
                                        <div class="user-avatar me-3" style="width: 40px; height: 40px; background: linear-gradient(135deg, #10b981, #059669);">
                                            {{ substr($brand->name, 0, 1) }}
                                        </div>
                                        <div>
                                            <h6 class="card-title mb-1">{{ $brand->name }}</h6>
                                            <small class="text-muted">
                                                {{ $agency->influencerRates->where('brand_id', $brand->id)->count() }} campaigns
                                            </small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="text-center py-4">
                    <i class="fas fa-tags fa-3x text-muted mb-3"></i>
                    <p class="text-muted mb-3">No brand partnerships yet.</p>
                    <p class="small text-muted">Brands will appear here when you create influencer rate records.</p>
                    <a href="{{ route('influencer-rates.create') }}" class="btn btn-primary">
                        <i class="fas fa-plus me-2"></i>Create First Campaign
                    </a>
                </div>
            @endif
        </div>
    </div>

    <!-- Recent Campaign Activities -->
    <div class="col-xl-6">
        <div class="bg-white rounded-3 shadow-sm p-4">
            <h5 class="mb-4">
                <i class="fas fa-clock text-info me-2"></i>
                Recent Campaign Activities
            </h5>
            
            @if($agency->influencerRates->count() > 0)
                <div class="space-y-3">
                    @foreach($agency->influencerRates->sortByDesc('created_at')->take(5) as $rate)
                        <div class="d-flex justify-content-between align-items-center p-3 mb-3" style="background: #f8fafc; border-radius: 0.5rem;">
                            <div class="d-flex align-items-center">
                                <div class="user-avatar me-3" style="width: 35px; height: 35px; background: linear-gradient(135deg, #f59e0b, #d97706);">
                                    {{ substr($rate->influencer->name, 0, 1) }}
                                </div>
                                <div>
                                    <div class="fw-semibold">{{ $rate->influencer->name }}</div>
                                    <small class="text-muted">{{ $rate->campaign->name }} • {{ $rate->brand->name }}</small>
                                </div>
                            </div>
                            <div class="text-end">
                                <div class="fw-bold text-success">৳{{ number_format($rate->total_amount, 2) }}</div>
                                <small class="text-muted">{{ $rate->created_at->format('M d') }}</small>
                            </div>
                        </div>
                    @endforeach
                </div>
                
                @if($agency->influencerRates->count() > 5)
                    <div class="text-center mt-3">
                        <a href="{{ route('influencer-rates.filter.agency', $agency) }}" class="btn btn-sm btn-outline-info">
                            View All {{ $agency->influencerRates->count() }} Campaigns
                        </a>
                    </div>
                @endif
            @else
                <div class="text-center py-4">
                    <i class="fas fa-bullhorn fa-3x text-muted mb-3"></i>
                    <p class="text-muted mb-3">No campaign activities yet.</p>
                    <a href="{{ route('influencer-rates.create') }}" class="btn btn-primary">
                        <i class="fas fa-plus me-2"></i>Create First Campaign
                    </a>
                </div>
            @endif
        </div>
    </div>
</div>

<!-- Campaign Performance by Brand -->
{{-- @if($agency->activeBrands->count() > 0 && $agency->influencerRates->count() > 0)
<div class="bg-white rounded-3 shadow-sm p-4 mt-4">
    <h5 class="mb-4">
        <i class="fas fa-chart-bar text-primary me-2"></i>
        Campaign Performance by Brand
    </h5>
    
    <div class="table-responsive">
        <table class="table table-hover">
            <thead class="table-light">
                <tr>
                    <th class="border-0 fw-semibold">Brand</th>
                    <th class="border-0 fw-semibold">Campaigns</th>
                    <th class="border-0 fw-semibold">Influencers</th>
                    <th class="border-0 fw-semibold">Total Budget</th>
                    <th class="border-0 fw-semibold">Avg. Campaign Value</th>
                </tr>
            </thead>
            <tbody>
                @foreach($agency->activeBrands as $brand)
                    @php
                        $brandCampaigns = $agency->influencerRates->where('brand_id', $brand->id);
                        $totalBudget = $brandCampaigns->sum('total_amount');
                        $avgCampaign = $brandCampaigns->count() > 0 ? $totalBudget / $brandCampaigns->count() : 0;
                    @endphp
                    <tr>
                        <td>
                            <div class="d-flex align-items-center">
                                <div class="user-avatar me-3" style="width: 35px; height: 35px; background: linear-gradient(135deg, #10b981, #059669);">
                                    {{ substr($brand->name, 0, 1) }}
                                </div>
                                <span class="fw-semibold">{{ $brand->name }}</span>
                            </div>
                        </td>
                        <td>
                            <span class="badge bg-primary">{{ $brandCampaigns->count() }}</span>
                        </td>
                        <td>{{ $brandCampaigns->pluck('influencer_id')->unique()->count() }}</td>
                        <td>
                            <span class="fw-bold text-success">৳{{ number_format($totalBudget, 2) }}</span>
                        </td>
                        <td>৳{{ number_format($avgCampaign, 2) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endif --}}

<!-- Agency Information -->
<div class="bg-white rounded-3 shadow-sm p-4 mt-4">
    <h5 class="mb-4">
        <i class="fas fa-info-circle text-secondary me-2"></i>
        Agency Information
    </h5>
    
    <div class="row g-4">
        <div class="col-md-6">
            <div class="border rounded-3 p-3">
                <div class="d-flex align-items-center mb-2">
                    <i class="fas fa-calendar-plus text-primary me-2"></i>
                    <strong>Created Date</strong>
                </div>
                <p class="mb-0 text-muted">{{ $agency->created_at->format('F d, Y \a\t h:i A') }}</p>
            </div>
        </div>
        
        <div class="col-md-6">
            <div class="border rounded-3 p-3">
                <div class="d-flex align-items-center mb-2">
                    <i class="fas fa-edit text-success me-2"></i>
                    <strong>Last Updated</strong>
                </div>
                <p class="mb-0 text-muted">{{ $agency->updated_at->format('F d, Y \a\t h:i A') }}</p>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
.space-y-3 > * + * {
    margin-top: 0.75rem;
}
</style>
@endpush