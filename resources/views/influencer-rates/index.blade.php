{{-- File: resources/views/influencer-rates/index.blade.php --}}
@extends('home.home')

@section('title', 'Influencer Rates - Influence Hub')
@section('page-title', 'Influencer Rates')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="mb-1">Influencer Rates</h4>
        <p class="text-muted mb-0">Manage campaign rates and influencer partnerships</p>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('imports.index') }}" class="btn btn-outline-primary">
            <i class="fas fa-file-import me-2"></i>Import Excel / CSV
        </a>
        <a href="{{ route('submissions.create') }}" class="action-btn">
            <i class="fas fa-plus me-2"></i>Submit Campaign Data
        </a>
    </div>
</div>

<!-- Stats Row -->
<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="stat-card info">
            <div class="stat-icon">
                <i class="fas fa-dollar-sign"></i>
            </div>
            <div class="stat-number text-info">{{ $influencerRates->total() }}</div>
            <div class="stat-label">Total Rates</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card success">
            <div class="stat-icon">
                {{-- <i class="fas fa-chart-line"></i> --}}
            </div>
            <div class="stat-number text-success"><strong>৳</strong>{{ number_format($totalBudget, 0) }}</div>
            <div class="stat-label">Total Budget</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card warning">
            <div class="stat-icon">
                <i class="fas fa-users"></i>
            </div>
            <div class="stat-number text-warning">{{ $uniqueInfluencers }}</div>
            <div class="stat-label"> Influencers</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card primary">
            <div class="stat-icon">
                <i class="fas fa-bullhorn"></i>
            </div>
            <div class="stat-number text-primary">{{ $activeCampaigns }}</div>
            <div class="stat-label"> Campaigns</div>
        </div>
    </div>
</div>

<!-- Filters and Search -->
<div class="bg-white rounded-3 shadow-sm p-4 mb-4">
    <div class="row align-items-center">
        <div class="col-md-8">
            <div class="row g-3">
                <div class="col-md-3">
                    <select class="form-select" id="brandFilter">
                        <option value="">All Brands</option>
                        @foreach($filterBrands as $brand)
                            <option value="{{ $brand->id }}" {{ request('brand') == $brand->id ? 'selected' : '' }}>
                                {{ $brand->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <select class="form-select" id="agencyFilter">
                        <option value="">All Agencies</option>
                        @foreach($filterAgencies as $agency)
                            <option value="{{ $agency->id }}" {{ request('agency') == $agency->id ? 'selected' : '' }}>
                                {{ $agency->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <select class="form-select" id="campaignFilter">
                        <option value="">All Campaigns</option>
                        @foreach($filterCampaigns as $campaign)
                            <option value="{{ $campaign->id }}" {{ request('campaign') == $campaign->id ? 'selected' : '' }}>
                                {{ $campaign->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <button class="btn btn-outline-secondary w-100" onclick="clearFilters()">
                        <i class="fas fa-times me-2"></i>Clear Filters
                    </button>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="input-group">
                <span class="input-group-text">
                    <i class="fas fa-search"></i>
                </span>
                <input type="text" class="form-control" placeholder="Search influencers..." id="searchRates" value="{{ request('search') }}">
            </div>
        </div>
    </div>
</div>

<div class="bg-white rounded-3 shadow-sm">
    <div class="p-4 border-bottom">
        <div class="row align-items-center">
            <div class="col-md-6">
                <h5 class="mb-0">
                    {{-- <i class="fas fa-dollar-sign text-info me-2"></i> --}}
                    All Influencer Rates
                </h5>
            </div>
            <div class="col-md-6 text-end">
                <div class="dropdown">
                    <button class="btn btn-outline-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown">
                        <i class="fas fa-download me-2"></i>Export
                    </button>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="#"><i class="fas fa-file-csv me-2"></i>Export CSV</a></li>
                        <li><a class="dropdown-item" href="#"><i class="fas fa-file-excel me-2"></i>Export Excel</a></li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th class="border-0 fw-semibold">#</th>
                    <th class="border-0 fw-semibold">Influencer</th>
                    <th class="border-0 fw-semibold">Campaign</th>
                    <th class="border-0 fw-semibold">Brand</th>
                    <th class="border-0 fw-semibold">Agency</th>
                    <th class="border-0 fw-semibold">Amount</th>
                    <th class="border-0 fw-semibold">Business Unit</th>
                    <th class="border-0 fw-semibold">Created</th>
                    <th class="border-0 fw-semibold">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($influencerRates as $rate)
                <tr>
                    <td>{{ $loop->iteration + ($influencerRates->currentPage() - 1) * $influencerRates->perPage() }}</td>
                    <td>
                        <div class="d-flex align-items-center">
                            <div class="user-avatar me-3" style="background: linear-gradient(135deg, #f59e0b, #d97706); width: 40px; height: 40px;">
                                {{ substr($rate->influencer->name, 0, 1) }}
                            </div>
                            <div>
                                <div class="fw-semibold">{{ $rate->influencer->name }}</div>
                                {{-- <small class="text-muted">Influencer</small> --}}
                            </div>
                        </div>
                    </td>
                    <td>
                        <span class="badge bg-info rounded-pill">
                            {{ $rate->campaign->name }}
                        </span>
                    </td>
                    <td>
                        <span class="badge bg-success">
                            {{ $rate->brand->name }}
                        </span>
                    </td>
                    <td>
                        <span class="badge" style="background: linear-gradient(135deg, #8b5cf6, #a855f7); color: white;">
                            {{ $rate->agency->name }}
                        </span>
                    </td>
                    <td>
                        <span class="fw-bold text-danger">
                            <strong>৳</strong>{{ number_format($rate->total_amount, 2) }}
                        </span>
                    </td>
                    <td>
                        <span class="badge bg-primary">
                            {{ $rate->businessUnit->name }}
                        </span>
                    </td>
                    <td>
                        <span class="text-muted">{{ $rate->created_at->format('M d, Y') }}</span>
                        <br>
                        <small class="text-muted">{{ $rate->created_at->diffForHumans() }}</small>
                    </td>
                    <td>
                        <div class="dropdown">
                            <button class="btn btn-sm btn-outline-danger dropdown-toggle" type="button" data-bs-toggle="dropdown">
                               Actions
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li>
                                    <a class="dropdown-item" href="{{ route('influencer-rates.show', $rate) }}">
                                        <i class="fas fa-eye me-2 text-info"></i>View Details
                                    </a>
                                </li>
                                <li>
                                    <a class="dropdown-item" href="{{ route('influencer-rates.edit', $rate) }}">
                                        <i class="fas fa-edit me-2 text-warning"></i>Edit Rate
                                    </a>
                                </li>
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <form action="{{ route('influencer-rates.destroy', $rate) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this influencer rate?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="dropdown-item text-danger">
                                            <i class="fas fa-trash me-2"></i>Delete Rate
                                        </button>
                                    </form>
                                </li>
                            </ul>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="9" class="text-center py-5">
                        <div class="py-4">
                            <i class="fas fa-dollar-sign fa-4x text-muted mb-3" style="opacity: 0.3;"></i>
                            <h5 class="text-muted mb-3">No Influencer Rates Found</h5>
                            <p class="text-muted mb-4">Start building your influencer campaigns by adding the first rate.</p>
                            <a href="{{ route('submissions.create') }}" class="action-btn">
                                <i class="fas fa-plus me-2"></i>Add First Rate
                            </a>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    
    @if($influencerRates->hasPages())
    <div class="px-4 py-3 border-top">
        <div class="d-flex justify-content-between align-items-center">
            <div class="text-muted">
                Showing {{ $influencerRates->firstItem() }} to {{ $influencerRates->lastItem() }} of {{ $influencerRates->total() }} rates
            </div>
            <div>
                {{ $influencerRates->appends(request()->query())->onEachSide(1)->links('pagination::bootstrap-5') }}

            </div>
        </div>
    </div>
    @endif
</div>

<!-- Quick Insights -->
<div class="row g-4 mt-4">
    <div class="col-md-6">
        <div class="bg-white rounded-3 shadow-sm p-4">
            <h6 class="mb-3">
                <i class="fas fa-chart-pie text-success me-2"></i>
                Top Brands by Budget
            </h6>
            @if(isset($topBrands) && $topBrands->count() > 0)
                @foreach($topBrands->take(5) as $brand)
                    <div class="d-flex justify-content-between align-items-center mb-3 p-3" style="background: #f0fdf4; border-radius: 0.5rem;">
                        <div class="d-flex align-items-center">
                            <div class="user-avatar me-3" style="width: 35px; height: 35px; background: linear-gradient(135deg, #10b981, #059669);">
                                {{ substr($brand->name, 0, 1) }}
                            </div>
                            <div>
                                <div class="fw-semibold">{{ $brand->name }}</div>
                                <small class="text-muted">{{ $brand->influencer_rates_count }} campaigns</small>
                            </div>
                        </div>
                        <div class="fw-bold text-success"><strong>৳</strong>{{ number_format($brand->total_budget, 0) }}</div>
                    </div>
                @endforeach
            @else
                <p class="text-muted">No data available</p>
            @endif
        </div>
    </div>

    <div class="col-md-6">
        <div class="bg-white rounded-3 shadow-sm p-4">
            <h6 class="mb-3">
                <i class="fas fa-star text-warning me-2"></i>
                Top Influencers by Earnings
            </h6>
            @if(isset($topInfluencers) && $topInfluencers->count() > 0)
                @foreach($topInfluencers->take(5) as $influencer)
                    <div class="d-flex justify-content-between align-items-center mb-3 p-3" style="background: #fefce8; border-radius: 0.5rem;">
                        <div class="d-flex align-items-center">
                            <div class="user-avatar me-3" style="width: 35px; height: 35px; background: linear-gradient(135deg, #f59e0b, #d97706);">
                                {{ substr($influencer->name, 0, 1) }}
                            </div>
                            <div>
                                <div class="fw-semibold">{{ $influencer->name }}</div>
                                <small class="text-muted">{{ $influencer->influencer_rates_count }} campaigns</small>
                            </div>
                        </div>
                        <div class="fw-bold text-warning"><strong>৳</strong>{{ number_format($influencer->total_earnings, 0) }}</div>
                    </div>
                @endforeach
            @else
                <p class="text-muted">No data available</p>
            @endif
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
$(document).ready(function() {
    // Search functionality
    $('#searchRates').on('keyup', function() {
        const value = $(this).val().toLowerCase();
        $('tbody tr').filter(function() {
            $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1)
        });
    });

    // Filter functionality
    function applyFilters() {
        const brand = $('#brandFilter').val();
        const agency = $('#agencyFilter').val();
        const campaign = $('#campaignFilter').val();
        const search = $('#searchRates').val();
        
        const params = new URLSearchParams();
        if (brand) params.set('brand', brand);
        if (agency) params.set('agency', agency);
        if (campaign) params.set('campaign', campaign);
        if (search) params.set('search', search);
        
        window.location.href = '{{ route("influencer-rates.index") }}' + '?' + params.toString();
    }

    $('#brandFilter, #agencyFilter, #campaignFilter').on('change', applyFilters);

    // Clear filters
    window.clearFilters = function() {
        $('#brandFilter, #agencyFilter, #campaignFilter').val('');
        $('#searchRates').val('');
        window.location.href = '{{ route("influencer-rates.index") }}';
    };

    // Add animation to stat cards
    $('.stat-card').each(function(index) {
        $(this).css({
            'opacity': '0',
            'transform': 'translateY(20px)'
        }).delay(index * 100).animate({
            'opacity': '1'
        }, 500).css('transform', 'translateY(0)');
    });

    // Real-time search with enter key
    $('#searchRates').on('keypress', function(e) {
        if (e.which === 13) {
            applyFilters();
        }
    });
});
</script>
@endpush