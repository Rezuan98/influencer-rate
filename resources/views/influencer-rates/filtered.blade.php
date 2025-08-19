{{-- File: resources/views/influencer-rates/filtered.blade.php --}}
@extends('home.home')

@section('title', 'Filtered Rates - ' . $filterTitle)
@section('page-title', $filterTitle . ' Rates')

@section('content')
<!-- Filter Header -->
<div class="bg-white rounded-3 shadow-sm p-4 mb-4">
    <div class="row align-items-center">
        <div class="col-md-8">
            <div class="d-flex align-items-center">
                <div class="user-avatar me-4" style="width: 60px; height: 60px; font-size: 1.5rem; background: {{ $filterColor ?? 'linear-gradient(135deg, #6366f1, #8b5cf6)' }};">
                    <i class="{{ $filterIcon ?? 'fas fa-filter' }}"></i>
                </div>
                <div>
                    <h3 class="mb-1">{{ $filterTitle }} Rates</h3>
                    <p class="text-muted mb-2">{{ $filterDescription ?? 'Filtered view of influencer rates' }}</p>
                    <div class="d-flex gap-3">
                        <span class="badge bg-primary">{{ $influencerRates->total() }} Total Rates</span>
                        <span class="badge bg-success">${{ number_format($totalBudget, 0) }} Total Budget</span>
                        @if(isset($entity))
                            <span class="badge bg-info">{{ $entity->name }}</span>
                        @endif
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4 text-md-end">
            <div class="d-flex flex-column flex-md-row gap-2">
                <a href="{{ route('influencer-rates.index') }}" class="btn btn-outline-secondary">
                    <i class="fas fa-arrow-left me-2"></i>All Rates
                </a>
                <a href="{{ route('influencer-rates.create') }}" class="action-btn">
                    <i class="fas fa-plus me-2"></i>Add New Rate
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Stats Row -->
<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="stat-card primary">
            <div class="stat-icon">
                <i class="fas fa-hashtag"></i>
            </div>
            <div class="stat-number text-primary">{{ $influencerRates->total() }}</div>
            <div class="stat-label">Total Rates</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card success">
            <div class="stat-icon">
                <i class="fas fa-dollar-sign"></i>
            </div>
            <div class="stat-number text-success">${{ number_format($totalBudget, 0) }}</div>
            <div class="stat-label">Total Budget</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card warning">
            <div class="stat-icon">
                <i class="fas fa-chart-line"></i>
            </div>
            <div class="stat-number text-warning">${{ number_format($averageRate, 0) }}</div>
            <div class="stat-label">Average Rate</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card info">
            <div class="stat-icon">
                <i class="fas fa-users"></i>
            </div>
            <div class="stat-number text-info">{{ $uniqueInfluencers }}</div>
            <div class="stat-label">Unique Influencers</div>
        </div>
    </div>
</div>

<!-- Additional Filters -->
<div class="bg-white rounded-3 shadow-sm p-4 mb-4">
    <div class="row align-items-center">
        <div class="col-md-8">
            <div class="row g-3">
                @if($filterType !== 'brand')
                <div class="col-md-3">
                    <select class="form-select" id="brandFilter">
                        <option value="">All Brands</option>
                        @foreach($availableBrands as $brand)
                            <option value="{{ $brand->id }}" {{ request('brand_filter') == $brand->id ? 'selected' : '' }}>
                                {{ $brand->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                @endif
                
                @if($filterType !== 'agency')
                <div class="col-md-3">
                    <select class="form-select" id="agencyFilter">
                        <option value="">All Agencies</option>
                        @foreach($availableAgencies as $agency)
                            <option value="{{ $agency->id }}" {{ request('agency_filter') == $agency->id ? 'selected' : '' }}>
                                {{ $agency->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                @endif
                
                @if($filterType !== 'campaign')
                <div class="col-md-3">
                    <select class="form-select" id="campaignFilter">
                        <option value="">All Campaigns</option>
                        @foreach($availableCampaigns as $campaign)
                            <option value="{{ $campaign->id }}" {{ request('campaign_filter') == $campaign->id ? 'selected' : '' }}>
                                {{ $campaign->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                @endif
                
                <div class="col-md-3">
                    <select class="form-select" id="sortFilter">
                        <option value="created_desc" {{ request('sort') == 'created_desc' ? 'selected' : '' }}>Newest First</option>
                        <option value="created_asc" {{ request('sort') == 'created_asc' ? 'selected' : '' }}>Oldest First</option>
                        <option value="amount_desc" {{ request('sort') == 'amount_desc' ? 'selected' : '' }}>Highest Amount</option>
                        <option value="amount_asc" {{ request('sort') == 'amount_asc' ? 'selected' : '' }}>Lowest Amount</option>
                        <option value="influencer_name" {{ request('sort') == 'influencer_name' ? 'selected' : '' }}>Influencer Name</option>
                    </select>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="input-group">
                <span class="input-group-text">
                    <i class="fas fa-search"></i>
                </span>
                <input type="text" class="form-control" placeholder="Search within results..." id="searchRates" value="{{ request('search') }}">
                <button class="btn btn-outline-secondary" onclick="clearFilters()">
                    <i class="fas fa-times"></i>
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Rates Table -->
<div class="bg-white rounded-3 shadow-sm">
    <div class="p-4 border-bottom">
        <div class="row align-items-center">
            <div class="col-md-6">
                <h5 class="mb-0">
                    <i class="{{ $filterIcon ?? 'fas fa-filter' }} me-2" style="color: {{ $filterIconColor ?? '#6366f1' }};"></i>
                    Filtered Results
                </h5>
            </div>
            <div class="col-md-6 text-end">
                <div class="dropdown">
                    <button class="btn btn-outline-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown">
                        <i class="fas fa-download me-2"></i>Export Filtered Data
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><a class="dropdown-item" href="#" onclick="exportData('csv')"><i class="fas fa-file-csv me-2"></i>Export CSV</a></li>
                        <li><a class="dropdown-item" href="#" onclick="exportData('excel')"><i class="fas fa-file-excel me-2"></i>Export Excel</a></li>
                        <li><a class="dropdown-item" href="#" onclick="exportData('pdf')"><i class="fas fa-file-pdf me-2"></i>Export PDF Report</a></li>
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
                    @if($filterType !== 'influencer')
                        <th class="border-0 fw-semibold">Influencer</th>
                    @endif
                    @if($filterType !== 'campaign')
                        <th class="border-0 fw-semibold">Campaign</th>
                    @endif
                    @if($filterType !== 'brand')
                        <th class="border-0 fw-semibold">Brand</th>
                    @endif
                    @if($filterType !== 'agency')
                        <th class="border-0 fw-semibold">Agency</th>
                    @endif
                    <th class="border-0 fw-semibold">Amount</th>
                    <th class="border-0 fw-semibold">Content Overview</th>
                    <th class="border-0 fw-semibold">Created</th>
                    <th class="border-0 fw-semibold">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($influencerRates as $rate)
                <tr>
                    <td>{{ $loop->iteration + ($influencerRates->currentPage() - 1) * $influencerRates->perPage() }}</td>
                    
                    @if($filterType !== 'influencer')
                    <td>
                        <div class="d-flex align-items-center">
                            <div class="user-avatar me-3" style="background: linear-gradient(135deg, #f59e0b, #d97706); width: 35px; height: 35px; font-size: 0.9rem;">
                                {{ substr($rate->influencer->name, 0, 1) }}
                            </div>
                            <div>
                                <div class="fw-semibold">{{ $rate->influencer->name }}</div>
                                <small class="text-muted">{{ $rate->influencer->influencerRates->count() }} campaigns</small>
                            </div>
                        </div>
                    </td>
                    @endif
                    
                    @if($filterType !== 'campaign')
                    <td>
                        <span class="badge bg-info rounded-pill">
                            {{ $rate->campaign->name }}
                        </span>
                    </td>
                    @endif
                    
                    @if($filterType !== 'brand')
                    <td>
                        <span class="badge bg-success">
                            {{ $rate->brand->name }}
                        </span>
                    </td>
                    @endif
                    
                    @if($filterType !== 'agency')
                    <td>
                        <span class="badge" style="background: linear-gradient(135deg, #8b5cf6, #a855f7); color: white;">
                            {{ $rate->agency->name }}
                        </span>
                    </td>
                    @endif
                    
                    <td>
                        <span class="fw-bold text-danger">
                            ${{ number_format($rate->total_amount, 2) }}
                        </span>
                    </td>
                    
                    <td>
                        <div class="content-preview" style="max-width: 250px;">
                            {{ Str::limit($rate->content_overview, 80) }}
                            @if(strlen($rate->content_overview) > 80)
                                <button class="btn btn-sm btn-outline-secondary ms-1" onclick="showContentModal('{{ $rate->id }}')" title="View full content">
                                    <i class="fas fa-expand-alt"></i>
                                </button>
                            @endif
                        </div>
                    </td>
                    
                    <td>
                        <span class="text-muted">{{ $rate->created_at->format('M d, Y') }}</span>
                        <br>
                        <small class="text-muted">{{ $rate->created_at->diffForHumans() }}</small>
                    </td>
                    
                    <td>
                        <div class="dropdown">
                            <button class="btn btn-sm btn-outline-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown">
                                <i class="fas fa-cog me-1"></i>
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
                                    <form action="{{ route('influencer-rates.destroy', $rate) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="dropdown-item text-danger">
                                            <i class="fas fa-trash me-2"></i>Delete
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
                            <i class="fas fa-search fa-4x text-muted mb-3" style="opacity: 0.3;"></i>
                            <h5 class="text-muted mb-3">No Rates Found</h5>
                            <p class="text-muted mb-4">No influencer rates match your current filter criteria.</p>
                            <div class="d-flex gap-2 justify-content-center">
                                <button class="btn btn-outline-secondary" onclick="clearFilters()">
                                    <i class="fas fa-times me-2"></i>Clear Filters
                                </button>
                                <a href="{{ route('influencer-rates.create') }}" class="action-btn">
                                    <i class="fas fa-plus me-2"></i>Add New Rate
                                </a>
                            </div>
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
                {{ $influencerRates->appends(request()->query())->links() }}
            </div>
        </div>
    </div>
    @endif
</div>

<!-- Analysis Cards -->
@if($influencerRates->count() > 0)
<div class="row g-4 mt-4">
    <!-- Rate Distribution -->
    <div class="col-md-6">
        <div class="bg-white rounded-3 shadow-sm p-4">
            <h6 class="mb-3">
                <i class="fas fa-chart-bar text-primary me-2"></i>
                Rate Distribution
            </h6>
            
            @php
                $rateRanges = [
                    ['min' => 0, 'max' => 500, 'label' => '$0 - $500'],
                    ['min' => 501, 'max' => 1000, 'label' => '$501 - $1,000'],
                    ['min' => 1001, 'max' => 2500, 'label' => '$1,001 - $2,500'],
                    ['min' => 2501, 'max' => 5000, 'label' => '$2,501 - $5,000'],
                    ['min' => 5001, 'max' => PHP_INT_MAX, 'label' => '$5,000+']
                ];
            @endphp
            
            @foreach($rateRanges as $range)
                @php
                    $count = $influencerRates->whereBetween('total_amount', [$range['min'], $range['max']])->count();
                    $percentage = $influencerRates->count() > 0 ? ($count / $influencerRates->count()) * 100 : 0;
                @endphp
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div>
                        <span class="fw-semibold">{{ $range['label'] }}</span>
                        <small class="text-muted d-block">{{ $count }} rates</small>
                    </div>
                    <div class="d-flex align-items-center">
                        <div class="progress me-3" style="width: 100px; height: 8px;">
                            <div class="progress-bar bg-primary" style="width: {{ $percentage }}%"></div>
                        </div>
                        <span class="text-muted small">{{ number_format($percentage, 1) }}%</span>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    <!-- Performance Insights -->
    <div class="col-md-6">
        <div class="bg-white rounded-3 shadow-sm p-4">
            <h6 class="mb-3">
                <i class="fas fa-lightbulb text-warning me-2"></i>
                Key Insights
            </h6>
            
            <div class="space-y-3">
                <div class="d-flex justify-content-between align-items-center p-3" style="background: #f0fdf4; border-radius: 0.5rem;">
                    <div>
                        <div class="fw-semibold text-success">Highest Rate</div>
                        <small class="text-muted">${{ number_format($influencerRates->max('total_amount'), 2) }}</small>
                    </div>
                    <i class="fas fa-arrow-up text-success"></i>
                </div>
                
                <div class="d-flex justify-content-between align-items-center p-3" style="background: #fef3c7; border-radius: 0.5rem;">
                    <div>
                        <div class="fw-semibold text-warning">Lowest Rate</div>
                        <small class="text-muted">${{ number_format($influencerRates->min('total_amount'), 2) }}</small>
                    </div>
                    <i class="fas fa-arrow-down text-warning"></i>
                </div>
                
                <div class="d-flex justify-content-between align-items-center p-3" style="background: #f0f9ff; border-radius: 0.5rem;">
                    <div>
                        <div class="fw-semibold text-info">Median Rate</div>
                        <small class="text-muted">${{ number_format($medianRate ?? 0, 2) }}</small>
                    </div>
                    <i class="fas fa-chart-line text-info"></i>
                </div>
                
                @if(isset($entity) && $filterType !== 'business_unit')
                <div class="d-flex justify-content-between align-items-center p-3" style="background: #faf5ff; border-radius: 0.5rem;">
                    <div>
                        <div class="fw-semibold" style="color: #8b5cf6;">Total for {{ $entity->name }}</div>
                        <small class="text-muted">${{ number_format($totalBudget, 2) }}</small>
                    </div>
                    <i class="fas fa-calculator" style="color: #8b5cf6;"></i>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endif

<!-- Content Overview Modal -->
<div class="modal fade" id="contentModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="fas fa-file-alt me-2"></i>
                    Content Overview
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div id="modalContent" class="bg-light rounded p-3" style="min-height: 200px;">
                    <!-- Content will be loaded here -->
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<!-- Hidden content for modal -->
@foreach($influencerRates as $rate)
    <div id="content-{{ $rate->id }}" style="display: none;">
        {!! nl2br(e($rate->content_overview)) !!}
    </div>
@endforeach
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
        const params = new URLSearchParams(window.location.search);
        
        // Get current filter values
        const brandFilter = $('#brandFilter').val();
        const agencyFilter = $('#agencyFilter').val();
        const campaignFilter = $('#campaignFilter').val();
        const sortFilter = $('#sortFilter').val();
        const search = $('#searchRates').val();
        
        // Update parameters
        if (brandFilter) params.set('brand_filter', brandFilter);
        else params.delete('brand_filter');
        
        if (agencyFilter) params.set('agency_filter', agencyFilter);
        else params.delete('agency_filter');
        
        if (campaignFilter) params.set('campaign_filter', campaignFilter);
        else params.delete('campaign_filter');
        
        if (sortFilter) params.set('sort', sortFilter);
        else params.delete('sort');
        
        if (search) params.set('search', search);
        else params.delete('search');
        
        // Redirect with new parameters
        window.location.href = window.location.pathname + '?' + params.toString();
    }

    // Bind filter events
    $('#brandFilter, #agencyFilter, #campaignFilter, #sortFilter').on('change', applyFilters);
    $('#searchRates').on('keypress', function(e) {
        if (e.which === 13) {
            applyFilters();
        }
    });

    // Clear filters
    window.clearFilters = function() {
        const params = new URLSearchParams(window.location.search);
        params.delete('brand_filter');
        params.delete('agency_filter');
        params.delete('campaign_filter');
        params.delete('sort');
        params.delete('search');
        
        window.location.href = window.location.pathname + '?' + params.toString();
    };

    // Export functions
    window.exportData = function(format) {
        const params = new URLSearchParams(window.location.search);
        params.set('export', format);
        window.open(window.location.pathname + '?' + params.toString());
    };

    // Show content modal
    window.showContentModal = function(rateId) {
        const content = document.getElementById(`content-${rateId}`).innerHTML;
        document.getElementById('modalContent').innerHTML = content;
        const modal = new bootstrap.Modal(document.getElementById('contentModal'));
        modal.show();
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
});
</script>
@endpush

@push('styles')
<style>
.space-y-3 > * + * {
    margin-top: 0.75rem;
}

.content-preview {
    font-size: 0.9rem;
    line-height: 1.4;
}

.progress {
    background-color: #e5e7eb;
}

.badge {
    font-size: 0.8rem;
}

.table td {
    vertical-align: middle;
}

.modal-content {
    border-radius: 1rem;
    border: none;
}

#modalContent {
    line-height: 1.6;
    font-size: 0.95rem;
    color: #374151;
    white-space: pre-wrap;
}

.user-avatar {
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-weight: 600;
    border-radius: 50%;
}

@media (max-width: 768px) {
    .table-responsive {
        font-size: 0.9rem;
    }
    
    .user-avatar {
        width: 30px !important;
        height: 30px !important;
        font-size: 0.8rem !important;
    }
    
    .content-preview {
        max-width: 150px !important;
    }
}
</style>
@endpush