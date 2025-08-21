{{-- File: resources/views/brands/index.blade.php --}}
@extends('home.home')

@section('title', 'Brands - Influence Hub')
@section('page-title', 'Brands')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="mb-1">Brand Portfolio</h4>
        <p class="text-muted mb-0">Manage your brand portfolio and campaign activities</p>
    </div>
    <a href="{{ route('brands.create') }}" class="action-btn">
        <i class="fas fa-plus me-2"></i>Add New Brand
    </a>
</div>

<!-- Stats Row -->
<div class="row g-3 mb-4">
    <div class="col-md-6">
        <div class="stat-card success">
            <div class="stat-icon">
                <i class="fas fa-tags"></i>
            </div>
            <div class="stat-number text-success">{{ $brands->total() }}</div>
            <div class="stat-label">Brands in Influencer Campaigns</div>
        </div>
    </div>
    {{-- <div class="col-md-3">
        <div class="stat-card primary">
            <div class="stat-icon">
                <i class="fas fa-building"></i>
            </div>
            <div class="stat-number text-primary">{{ $brands->sum(function($brand) { return $brand->businessUnits->count(); }) }}</div>
            <div class="stat-label">Business Unit Connections</div>
        </div>
    </div> --}}
    {{-- <div class="col-md-4">
        <div class="stat-card warning">
            <div class="stat-icon">
                <i class="fas fa-handshake"></i>
            </div>
            <div class="stat-number text-warning">{{ $brands->sum(function($brand) { return $brand->agencies->count(); }) }}</div>
            <div class="stat-label">Agency Partnerships</div>
        </div>
    </div> --}}
    <div class="col-md-6">
        <div class="stat-card info">
            <div class="stat-icon">
                <i class="fas fa-bullhorn"></i>
            </div>
            <div class="stat-number text-info">{{ $brands->sum(function($brand) { return $brand->influencerRates->pluck('campaign_id')->unique()->count(); }) }}</div>
            <div class="stat-label">Campaigns</div>
        </div>
    </div>
</div>

<div class="bg-white rounded-3 shadow-sm">
    <div class="p-4 border-bottom">
        <div class="row align-items-center">
            <div class="col-md-6">
                <h5 class="mb-0">
                    <i class="fas fa-tags text-success me-2"></i>
                    All Brands
                </h5>
            </div>
            <div class="col-md-6">
                <div class="d-flex gap-3 justify-content-end">
                    <div class="input-group" style="max-width: 300px;">
                        <span class="input-group-text">
                            <i class="fas fa-search"></i>
                        </span>
                        <input type="text" class="form-control" placeholder="Search brands..." id="searchBrands">
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th class="border-0 fw-semibold">#</th>
                    <th class="border-0 fw-semibold">Brand Name</th>
                    {{-- <th class="border-0 fw-semibold">Business Units</th> --}}
                    <th class="border-0 fw-semibold">Agencies</th>
                    <th class="border-0 fw-semibold">Campaigns</th>
                    <th class="border-0 fw-semibold">Total Budget</th>
                    
                    <th class="border-0 fw-semibold">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($brands as $brand)
                <tr>
                    <td>{{ $loop->iteration + ($brands->currentPage() - 1) * $brands->perPage() }}</td>
                    <td>
                        <div class="d-flex align-items-center">
                            <div class="user-avatar me-3" style="width: 40px; height: 40px; background: linear-gradient(135deg, #10b981, #059669);">
                                {{ substr($brand->name, 0, 1) }}
                            </div>
                            <div>
                                <div class="fw-semibold">{{ $brand->name }}</div>
                                {{-- <small class="text-muted">Brand</small> --}}
                            </div>
                        </div>
                    </td>
                    {{-- <td>
                        @if($brand->businessUnits->count() > 0)
                            <div class="d-flex flex-wrap gap-1">
                                @foreach($brand->businessUnits->take(2) as $businessUnit)
                                    <span class="badge" style="background: linear-gradient(135deg, #6366f1, #8b5cf6); color: white; font-size: 0.75rem;">
                                        {{ $businessUnit->name }}
                                    </span>
                                @endforeach
                                @if($brand->businessUnits->count() > 2)
                                    <span class="badge bg-secondary">+{{ $brand->businessUnits->count() - 2 }} more</span>
                                @endif
                            </div>
                        @else
                            <span class="text-muted">No business units</span>
                        @endif
                    </td> --}}
                    <td>
    @if($brand->activeAgencies->count() > 0)
        <span class="badge bg-info rounded-pill">
            {{ $brand->activeAgencies->count() }} agencies
        </span>
    @else
        <span class="text-muted">No agencies</span>
    @endif
</td>
                    <td>
                        @if($brand->influencerRates->pluck('campaign_id')->unique()->count() > 0)
                            <span class="badge bg-warning rounded-pill">
                                {{ $brand->influencerRates->pluck('campaign_id')->unique()->count() }} campaigns
                            </span>
                        @else
                            <span class="text-muted">No campaigns</span>
                        @endif
                    </td>
                    <td>
                        @if($brand->influencerRates->sum('total_amount') > 0)
                            <span class="fw-bold text-success">
                                <strong>৳</strong>{{ number_format($brand->influencerRates->sum('total_amount'), 2) }}
                            </span>
                        @else
                            <span class="text-muted"><strong>৳</strong>0.00</span>
                        @endif
                    </td>
                    
                    <td>
                        <div class="dropdown">
                            <button class="btn btn-sm btn-outline-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown">
                                <i class="fas fa-cog me-1"></i>Actions
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li>
                                    <a class="dropdown-item" href="{{ route('brands.show', $brand) }}">
                                        <i class="fas fa-eye me-2 text-info"></i>View Details
                                    </a>
                                </li>
                                <li>
                                    <a class="dropdown-item" href="{{ route('brands.edit', $brand) }}">
                                        <i class="fas fa-edit me-2 text-warning"></i>Edit Brand
                                    </a>
                                </li>
                                
                              
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <form action="{{ route('brands.destroy', $brand) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this brand? This will also remove all associated campaigns and partnerships.')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="dropdown-item text-danger">
                                            <i class="fas fa-trash me-2"></i>Delete Brand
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
                            <i class="fas fa-tags fa-4x text-muted mb-3" style="opacity: 0.3;"></i>
                            <h5 class="text-muted mb-3">No Brands Found</h5>
                            <p class="text-muted mb-4">Start building your brand portfolio by adding your first brand.</p>
                            <a href="{{ route('brands.create') }}" class="action-btn">
                                <i class="fas fa-plus me-2"></i>Add First Brand
                            </a>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    
    @if($brands->hasPages())
    <div class="px-4 py-3 border-top">
        <div class="d-flex justify-content-between align-items-center">
            <div class="text-muted">
                Showing {{ $brands->firstItem() }} to {{ $brands->lastItem() }} of {{ $brands->total() }} brands
            </div>
            <div>
               {{ $brands->onEachSide(1)->links('pagination::bootstrap-5') }}

            </div>
        </div>
    </div>
    @endif
</div>

<!-- Quick Actions Card -->
@if($brands->count() > 0)
<div class="row g-4 mt-4">
    <div class="col-xl-6">
        <div class="bg-white rounded-3 shadow-sm p-4">
            <h6 class="mb-3">
                <i class="fas fa-bolt text-warning me-2"></i>
                Quick Actions
            </h6>
            <div class="d-flex flex-wrap gap-2">
                <a href="{{ route('brands.create') }}" class="btn btn-outline-success btn-sm">
                    <i class="fas fa-plus me-1"></i>Add Brand
                </a>
                <a href="{{ route('campaigns.create') }}" class="btn btn-outline-primary btn-sm">
                    <i class="fas fa-bullhorn me-1"></i>New Campaign
                </a>
                <a href="{{ route('influencer-rates.index') }}" class="btn btn-outline-info btn-sm">
                    <i class="fas fa-chart-line me-1"></i>View Reports
                </a>
            </div>
        </div>
    </div>
    
    <div class="col-xl-6">
        <div class="bg-white rounded-3 shadow-sm p-4">
            <h6 class="mb-3">
                <i class="fas fa-trophy text-success me-2"></i>
                Top Performing Brands
            </h6>
            @foreach($brands->sortByDesc(function($brand) { return $brand->influencerRates->sum('total_amount'); })->take(3) as $topBrand)
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <div class="d-flex align-items-center">
                        <div class="user-avatar me-2" style="width: 25px; height: 25px; font-size: 0.75rem; background: linear-gradient(135deg, #10b981, #059669);">
                            {{ substr($topBrand->name, 0, 1) }}
                        </div>
                        <small class="fw-semibold">{{ $topBrand->name }}</small>
                    </div>
                    <small class="text-success fw-bold"><strong>৳</strong>{{ number_format($topBrand->influencerRates->sum('total_amount'), 0) }}</small>
                </div>
            @endforeach
        </div>
    </div>
</div>
@endif
@endsection

@push('scripts')
<script>
$(document).ready(function() {
    // Search functionality
    $('#searchBrands').on('keyup', function() {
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
});
</script>
@endpush

@push('styles')
    <style>
ul.pagination { font-size: .875rem; }                /* smaller text */
ul.pagination .page-link { padding: .25rem .5rem; }  /* tighter buttons */
        </style>
@endpush