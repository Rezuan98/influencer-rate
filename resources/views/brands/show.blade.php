{{-- File: resources/views/brands/show.blade.php --}}
@extends('home.home')

@section('title', $brand->name . ' - Brands')
@section('page-title', 'Brand Details')

@section('content')
<!-- Brand Header -->
<div class="bg-white rounded-3 shadow-sm p-4 mb-4">
    <div class="row align-items-center">
        <div class="col-md-8">
            <div class="d-flex align-items-center">
                <div class="user-avatar me-4" style="width: 60px; height: 60px; font-size: 1.5rem; background: linear-gradient(135deg, #10b981, #059669);">
                    {{ substr($brand->name, 0, 1) }}
                </div>
                <div>
                    <h3 class="mb-1">{{ $brand->name }}</h3>
                    <p class="text-muted mb-2">Brand Profile</p>
                    <div class="d-flex gap-3">
                        <span class="badge" style="background: linear-gradient(135deg, #6366f1, #8b5cf6); color: white;">
                            {{ $brand->activeBusinessUnits->count() }} Business Units
                        </span>
                        <span class="badge bg-info">
                            {{ $brand->activeAgencies->count() }} Agency Partners
                        </span>
                        <span class="badge bg-success">
                            {{ $brand->influencerRates->pluck('campaign_id')->unique()->count() }} Active Campaigns
                        </span>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4 text-md-end">
            <div class="d-flex flex-column flex-md-row gap-2">
                <a href="{{ route('brands.edit', $brand) }}" class="btn btn-outline-primary">
                    <i class="fas fa-edit me-2"></i>Edit Brand
                </a>
                <a href="{{ route('brands.index') }}" class="action-btn">
                    <i class="fas fa-arrow-left me-2"></i>Back to Brands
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
                <i class="fas fa-building"></i>
            </div>
            <div class="stat-number text-primary">{{ $brand->activeBusinessUnits->count() }}</div>
            <div class="stat-label">Active Business Units</div>
        </div>
    </div>
    
    
    
    <div class="col-xl-4 col-md-6">
        <div class="stat-card warning">
            <div class="stat-icon">
                <i class="fas fa-bullhorn"></i>
            </div>
            <div class="stat-number text-warning">{{ $brand->influencerRates->pluck('campaign_id')->unique()->count() }}</div>
            <div class="stat-label">Active Campaigns</div>
        </div>
    </div>
    
    <div class="col-xl-4 col-md-6">
        <div class="stat-card danger">
            
            <div class="stat-number text-danger">৳{{ number_format($brand->influencerRates->sum('total_amount'), 0) }}</div>
            <div class="stat-label">Total Campaign Budget</div>
        </div>
    </div>
</div>

<div class="row g-4">
    <!-- Active Business Units -->
    <div class="col-xl-6">
        <div class="bg-white rounded-3 shadow-sm p-4">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h5 class="mb-0">
                    <i class="fas fa-building text-primary me-2"></i>
                     Business Units
                </h5>
                <span class="badge bg-primary">{{ $brand->activeBusinessUnits->count() }} units</span>
            </div>
            
            @if($brand->activeBusinessUnits->count() > 0)
                <div class="row g-3">
                    @foreach($brand->activeBusinessUnits as $businessUnit)
                        <div class="col-md-6">
                            <div class="card border-0" style="background: linear-gradient(135deg, #f0f9ff, #dbeafe);">
                                <div class="card-body p-3">
                                    <div class="d-flex align-items-center">
                                        <div class="user-avatar me-3" style="width: 40px; height: 40px; background: linear-gradient(135deg, #6366f1, #8b5cf6);">
                                            {{ substr($businessUnit->name, 0, 1) }}
                                        </div>
                                        <div>
                                            <h6 class="card-title mb-1">{{ $businessUnit->name }}</h6>
                                            <small class="text-muted">
                                                {{ $brand->influencerRates->where('business_unit_id', $businessUnit->id)->count() }} campaigns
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
                    <i class="fas fa-building fa-3x text-muted mb-3"></i>
                    <p class="text-muted mb-3">No business units connected yet.</p>
                    <p class="small text-muted">Business units will appear here when you create influencer rate records.</p>
                    <a href="{{ route('influencer-rates.create') }}" class="btn btn-primary">
                        <i class="fas fa-plus me-2"></i>Create First Campaign
                    </a>
                </div>
            @endif
        </div>
    </div>

    <!-- Active Agency Partners -->
    <div class="col-xl-6">
        <div class="bg-white rounded-3 shadow-sm p-4">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h5 class="mb-0">
                    <i class="fas fa-handshake text-success me-2"></i>
                     Agency Partners
                </h5>
                <span class="badge bg-success">{{ $brand->activeAgencies->count() }} agencies</span>
            </div>
            
            @if($brand->activeAgencies->count() > 0)
                <div class="space-y-3">
                    @foreach($brand->activeAgencies as $agency)
                        @php
                            $agencyCampaigns = $brand->influencerRates->where('agency_id', $agency->id);
                        @endphp
                        <div class="d-flex justify-content-between align-items-center p-3 mb-3" style="background: #f8fafc; border-radius: 0.5rem;">
                            <div class="d-flex align-items-center">
                                <div class="user-avatar me-3" style="width: 35px; height: 35px; background: linear-gradient(135deg, #8b5cf6, #a855f7);">
                                    {{ substr($agency->name, 0, 1) }}
                                </div>
                                <div>
                                    <div class="fw-semibold">{{ $agency->name }}</div>
                                    <small class="text-muted">{{ $agencyCampaigns->count() }} campaigns</small>
                                </div>
                            </div>
                            <div class="text-end">
                                <div class="fw-bold text-success">৳{{ number_format($agencyCampaigns->sum('total_amount'), 2) }}</div>
                                <small class="text-muted">budget</small>
                            </div>
                        </div>
                    @endforeach
                </div>
                
                @if($brand->activeAgencies->count() > 5)
                    <div class="text-center mt-3">
                        <a href="{{ route('influencer-rates.index') }}?brand_id={{ $brand->id }}" class="btn btn-sm btn-outline-success">
                            View All {{ $brand->activeAgencies->count() }} Partners
                        </a>
                    </div>
                @endif
            @else
                <div class="text-center py-4">
                    <i class="fas fa-handshake fa-3x text-muted mb-3"></i>
                    <p class="text-muted mb-3">No agency partnerships yet.</p>
                    <p class="small text-muted">Agencies will appear here when you create influencer rate records.</p>
                    <a href="{{ route('influencer-rates.create') }}" class="btn btn-success">
                        <i class="fas fa-plus me-2"></i>Create First Campaign
                    </a>
                </div>
            @endif
        </div>
    </div>
</div>

<!-- Recent Campaign Activities -->
@if($brand->influencerRates->count() > 0)
<div class="bg-white rounded-3 shadow-sm p-4 mt-4">
    <h5 class="mb-4">
        <i class="fas fa-clock text-info me-2"></i>
        Recent Campaign Activities
    </h5>
    
    <div class="table-responsive">
        <table class="table table-hover">
            <thead class="table-light">
                <tr>
                    <th class="border-0 fw-semibold">Campaign</th>
                    <th class="border-0 fw-semibold">Influencer</th>
                    <th class="border-0 fw-semibold">Agency</th>
                    <th class="border-0 fw-semibold">Business Unit</th>
                    <th class="border-0 fw-semibold">Amount</th>
                    <th class="border-0 fw-semibold">Date</th>
                </tr>
            </thead>
            <tbody>
                @foreach($brand->influencerRates->sortByDesc('created_at')->take(10) as $rate)
                <tr>
                    <td>
                        <div class="fw-semibold">{{ $rate->campaign->name }}</div>
                        <small class="text-muted">Campaign</small>
                    </td>
                    <td>
                        <div class="d-flex align-items-center">
                            <div class="user-avatar me-2" style="width: 30px; height: 30px; background: linear-gradient(135deg, #f59e0b, #d97706);">
                                {{ substr($rate->influencer->name, 0, 1) }}
                            </div>
                            {{ $rate->influencer->name }}
                        </div>
                    </td>
                    <td>
                        @if($rate->agency)
                            <span class="badge" style="background: linear-gradient(135deg, #8b5cf6, #a855f7); color: white;">
                                {{ $rate->agency->name }}
                            </span>
                        @else
                            <span class="text-muted">Direct</span>
                        @endif
                    </td>
                    <td>
                        <span class="badge" style="background: linear-gradient(135deg, #6366f1, #8b5cf6); color: white;">
                            {{ $rate->businessUnit->name }}
                        </span>
                    </td>
                    <td>
                        <span class="fw-bold text-success">৳{{ number_format($rate->total_amount, 2) }}</span>
                    </td>
                    <td>{{ $rate->created_at->format('M d, Y') }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    
    <div class="text-center mt-3">
        <a href="{{ route('influencer-rates.index') }}?brand_id={{ $brand->id }}" class="btn btn-outline-info">
            <i class="fas fa-chart-line me-2"></i>View All Campaign Reports
        </a>
    </div>
</div>
@endif

<!-- Brand Information -->
<div class="bg-white rounded-3 shadow-sm p-4 mt-4">
    <h5 class="mb-4">
        <i class="fas fa-info-circle text-secondary me-2"></i>
        Brand Information
    </h5>
    
    <div class="row g-4">
        <div class="col-md-6">
            <div class="border rounded-3 p-3">
                <div class="d-flex align-items-center mb-2">
                    <i class="fas fa-tag text-success me-2"></i>
                    <strong>Brand Name</strong>
                </div>
                <p class="mb-0 text-muted">{{ $brand->name }}</p>
            </div>
        </div>
        
        <div class="col-md-6">
            <div class="border rounded-3 p-3">
                <div class="d-flex align-items-center mb-2">
                    <i class="fas fa-chart-line text-info me-2"></i>
                    <strong>Total Influencers</strong>
                </div>
                <p class="mb-0 text-muted">{{ $brand->influencerRates->pluck('influencer_id')->unique()->count() }} unique influencers</p>
            </div>
        </div>
        
        <div class="col-md-6">
            <div class="border rounded-3 p-3">
                <div class="d-flex align-items-center mb-2">
                    <i class="fas fa-calendar-plus text-success me-2"></i>
                    <strong>Created Date</strong>
                </div>
                <p class="mb-0 text-muted">{{ $brand->created_at->format('F d, Y \a\t h:i A') }}</p>
            </div>
        </div>
        
        <div class="col-md-6">
            <div class="border rounded-3 p-3">
                <div class="d-flex align-items-center mb-2">
                    <i class="fas fa-edit text-warning me-2"></i>
                    <strong>Last Updated</strong>
                </div>
                <p class="mb-0 text-muted">{{ $brand->updated_at->format('F d, Y \a\t h:i A') }}</p>
            </div>
        </div>
    </div>
</div>

<!-- Performance Summary -->
@if($brand->influencerRates->count() > 0)
<div class="row g-4 mt-4">
    <div class="col-xl-6">
        <div class="bg-white rounded-3 shadow-sm p-4">
            <h6 class="mb-3">
                <i class="fas fa-chart-pie text-primary me-2"></i>
                Campaign Performance by Agency
            </h6>
            
            @foreach($brand->activeAgencies as $agency)
                @php
                    $agencyPerformance = $brand->influencerRates->where('agency_id', $agency->id);
                    $percentage = $brand->influencerRates->sum('total_amount') > 0 ? 
                        ($agencyPerformance->sum('total_amount') / $brand->influencerRates->sum('total_amount')) * 100 : 0;
                @endphp
                <div class="mb-3">
                    <div class="d-flex justify-content-between align-items-center mb-1">
                        <small class="fw-semibold">{{ $agency->name }}</small>
                        <small class="text-muted">৳{{ number_format($agencyPerformance->sum('total_amount'), 0) }}</small>
                    </div>
                    <div class="progress" style="height: 8px;">
                        <div class="progress-bar" style="width: {{ $percentage }}%; background: linear-gradient(135deg, #8b5cf6, #a855f7);"></div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
    
    <div class="col-xl-6">
        <div class="bg-white rounded-3 shadow-sm p-4">
            <h6 class="mb-3">
                <i class="fas fa-users text-warning me-2"></i>
                Top Performing Influencers
            </h6>
            
            @foreach($brand->influencerRates->groupBy('influencer_id')->sortByDesc(function($group) { 
                return $group->sum('total_amount'); 
            })->take(5) as $influencerId => $rates)
                @php
                    $influencer = $rates->first()->influencer;
                    $totalAmount = $rates->sum('total_amount');
                @endphp
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div class="d-flex align-items-center">
                        <div class="user-avatar me-3" style="width: 35px; height: 35px; background: linear-gradient(135deg, #f59e0b, #d97706);">
                            {{ substr($influencer->name, 0, 1) }}
                        </div>
                        <div>
                            <div class="fw-semibold">{{ $influencer->name }}</div>
                            <small class="text-muted">{{ $rates->count() }} campaigns</small>
                        </div>
                    </div>
                    <div class="text-end">
                        <div class="fw-bold text-success">৳{{ number_format($totalAmount, 0) }}</div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>
@endif

<!-- Quick Actions -->
<div class="bg-white rounded-3 shadow-sm p-4 mt-4">
    <h6 class="mb-3">
        <i class="fas fa-bolt text-warning me-2"></i>
        Quick Actions
    </h6>
    <div class="d-flex flex-wrap gap-2">
        <a href="{{ route('brands.edit', $brand) }}" class="btn btn-outline-primary btn-sm">
            <i class="fas fa-edit me-1"></i>Edit Brand
        </a>
        <a href="{{ route('influencer-rates.create') }}" class="btn btn-outline-success btn-sm">
            <i class="fas fa-plus me-1"></i>Create Campaign
        </a>
        <a href="{{ route('influencer-rates.index') }}?brand_id={{ $brand->id }}" class="btn btn-outline-info btn-sm">
            <i class="fas fa-chart-line me-1"></i>View All Reports
        </a>
        <a href="{{ route('brands.index') }}" class="btn btn-outline-secondary btn-sm">
            <i class="fas fa-arrow-left me-1"></i>Back to Brands
        </a>
    </div>
</div>
@endsection

@push('styles')
<style>
.space-y-3 > * + * {
    margin-top: 0.75rem;
}

.progress-bar {
    border-radius: 4px;
}
</style>
@endpush