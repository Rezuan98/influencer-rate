{{-- File: resources/views/business-units/show.blade.php --}}
@extends('home.home')

@section('title', $businessUnit->name . ' - Business Units')
@section('page-title', 'Business Unit Details')

@section('content')
<!-- Business Unit Header -->
<div class="bg-white rounded-3 shadow-sm p-4 mb-4">
    <div class="row align-items-center">
        <div class="col-md-8">
            <div class="d-flex align-items-center">
                <div class="user-avatar me-4" style="width: 60px; height: 60px; font-size: 1.5rem; background: linear-gradient(135deg, #6366f1, #8b5cf6);">
                    {{ substr($businessUnit->name, 0, 1) }}
                </div>
                <div>
                    <h3 class="mb-1">{{ $businessUnit->name }}</h3>
                    <p class="text-muted mb-2">Unilever Business Unit</p>
                    <div class="d-flex gap-3">
                        <span class="badge bg-success">{{ $businessUnit->activeBrands->count() }}  Brands</span>
                        <span class="badge" style="background: linear-gradient(135deg, #6366f1, #8b5cf6); color: white;">
                            {{ $businessUnit->influencerRates->count() }}  Campaigns
                        </span>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4 text-md-end">
            <div class="d-flex flex-column flex-md-row gap-2">
                <a href="{{ route('business-units.edit', $businessUnit) }}" class="btn btn-outline-primary">
                    <i class="fas fa-edit me-2"></i>Edit Unit
                </a>
                <a href="{{ route('business-units.index') }}" class="action-btn">
                    <i class="fas fa-arrow-left me-2"></i>Back to List
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Stats Cards -->
<div class="row g-4 mb-4">
    <div class="col-xl-4 col-md-6">
        <div class="stat-card primary">
            <div class="stat-icon">
                <i class="fas fa-tags"></i>
            </div>
            <div class="stat-number text-primary">{{ $businessUnit->activeBrands->count() }}</div>
            <div class="stat-label"> Brands</div>
        </div>
    </div>
    
    <div class="col-xl-4 col-md-6">
        <div class="stat-card success">
            <div class="stat-icon">
                <i class="fas fa-bullhorn"></i>
            </div>
            <div class="stat-number text-success">{{ $businessUnit->influencerRates->count() }}</div>
            <div class="stat-label">Total Campaigns</div>
        </div>
    </div>
    
    <div class="col-xl-4 col-md-6">
        <div class="stat-card warning">
            <div class="stat-icon">
                <i class="fas fa-users"></i>
            </div>
            <div class="stat-number text-warning">{{ $businessUnit->influencerRates->pluck('influencer_id')->unique()->count() }}</div>
            <div class="stat-label">Unique Influencers</div>
        </div>
    </div>
    
    
</div>

<div class="row g-4">
    <!-- Active Brand Portfolio -->
    <div class="col-xl-6">
        <div class="bg-white rounded-3 shadow-sm p-4">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h5 class="mb-0">
                    <i class="fas fa-tags text-success me-2"></i>
                     Brand 
                </h5>
                <span class="badge bg-info">{{ $businessUnit->activeBrands->count() }} brands</span>
            </div>
            
            @if($businessUnit->activeBrands->count() > 0)
                <div class="row g-3">
                    @foreach($businessUnit->activeBrands as $brand)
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
                                                {{ $businessUnit->influencerRates->where('brand_id', $brand->id)->count() }} campaigns
                                            </small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
                
                <!-- Summary Stats -->
                <div class="mt-4 pt-3 border-top">
                    <div class="row text-center">
                        <div class="col-4">
                            <div class="fw-bold text-success">{{ $businessUnit->activeBrands->count() }}</div>
                            <small class="text-muted"> Brands</small>
                        </div>
                        <div class="col-4">
                            <div class="fw-bold text-primary">{{ $businessUnit->influencerRates->count() }}</div>
                            <small class="text-muted">Total Campaigns</small>
                        </div>
                        <div class="col-4">
                            <div class="fw-bold text-warning">৳{{ number_format($businessUnit->influencerRates->sum('total_amount'), 0) }}</div>
                            <small class="text-muted">Total Budget</small>
                        </div>
                    </div>
                </div>
            @else
                <div class="text-center py-4">
                    <i class="fas fa-tags fa-3x text-muted mb-3"></i>
                    <p class="text-muted mb-3">No  brands yet.</p>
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
            
            @if($businessUnit->influencerRates->count() > 0)
                <div class="space-y-3">
                    @foreach($businessUnit->influencerRates->sortByDesc('created_at')->take(5) as $rate)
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
                
                @if($businessUnit->influencerRates->count() > 5)
                    <div class="text-center mt-3">
                        <a href="{{ route('influencer-rates.filter.business-unit', $businessUnit) }}" class="btn btn-sm btn-outline-info">
                            View All {{ $businessUnit->influencerRates->count() }} Campaigns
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




@endsection

@push('styles')
<style>
.space-y-3 > * + * {
    margin-top: 0.75rem;
}
</style>
@endpush