{{-- File: resources/views/business-units/index.blade.php --}}
@extends('home.home')

@section('title', 'Business Units - Influence Hub')
@section('page-title', 'Business Units')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    {{-- <div>
        <h4 class="mb-1">Business Units</h4>
        <p class="text-muted mb-0">Manage your organizational business units</p>
    </div> --}}
    <a href="{{ route('business-units.create') }}" class="action-btn">
        <i class="fas fa-plus me-2"></i>Add New Business Unit
    </a>
</div>

<!-- Stats Row -->
<!-- Stats Row -->
<div class="row g-3 mb-4">
    <div class="col-md-6">
        <div class="stat-card primary">
            <div class="stat-icon">
                <i class="fas fa-building"></i>
            </div>
            <div class="stat-number text-primary">{{ $stats['total_units'] }}</div>
            <div class="stat-label">Total Business Units</div>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="stat-card info">
            <div class="stat-icon">
                
            </div>
            <div class="stat-number text-info"><strong>৳</strong>{{ number_format($stats['total_budget'], 0) }}</div>
            <div class="stat-label">Total Budget </div>
        </div>
    </div>
</div>

<div class="bg-white rounded-3 shadow-sm">
    <div class="p-4 border-bottom">
        <div class="row align-items-center">
            <div class="col-md-6">
                <h5 class="mb-0">
                    <i class="fas fa-building text-primary me-2"></i>
                    All Business Units
                </h5>
            </div>
            <div class="col-md-6 text-end">
                <div class="input-group" style="max-width: 300px; margin-left: auto;">
                    <span class="input-group-text">
                        <i class="fas fa-search"></i>
                    </span>
                    <input type="text" class="form-control" placeholder="Search business units..." id="searchBusinessUnits">
                </div>
            </div>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th class="border-0 fw-semibold">#</th>
                    <th class="border-0 fw-semibold">Business Unit Name</th>
                    <th class="border-0 fw-semibold">Brand Portfolio</th>
                    <th class="border-0 fw-semibold"> Campaigns</th>
                    <th class="border-0 fw-semibold">Total Budget</th>
                    
                    <th class="border-0 fw-semibold">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($businessUnits as $businessUnit)
                <tr>
                    <td>{{ $loop->iteration + ($businessUnits->currentPage() - 1) * $businessUnits->perPage() }}</td>
                    <td>
                        <div class="d-flex align-items-center">
                            <div class="user-avatar me-3" style="background: linear-gradient(135deg, #6366f1, #8b5cf6); width: 40px; height: 40px;">
                                {{ substr($businessUnit->name, 0, 1) }}
                            </div>
                            <div>
                                <div class="fw-semibold">{{ $businessUnit->name }}</div>
                                {{-- <small class="text-muted">Business Unit</small> --}}
                            </div>
                        </div>
                    </td>
                    <td>
    @if($businessUnit->activeBrands->count() > 0)
        <div class="d-flex flex-wrap gap-1">
            @foreach($businessUnit->activeBrands->take(3) as $brand)
                <span class="badge" style="background: linear-gradient(135deg, #10b981, #059669); color: white; font-size: 0.75rem;">
                    {{ $brand->name }}
                </span>
            @endforeach
            @if($businessUnit->activeBrands->count() > 3)
                <span class="badge bg-secondary">+{{ $businessUnit->activeBrands->count() - 3 }} more</span>
            @endif
        </div>
    @else
        <span class="text-muted">No brands yet</span>
    @endif
</td>
                    <td>
                        <span class="badge bg-primary rounded-pill">
                            {{ $businessUnit->influencerRates->pluck('campaign_id')->unique()->count() }} campaigns
                        </span>
                    </td>
                    <td>
                        @if($businessUnit->influencerRates->sum('total_amount') > 0)
                            <span class="fw-bold text-success">
                                <strong>৳</strong>{{ number_format($businessUnit->influencerRates->sum('total_amount'), 2) }}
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
                                    <a class="dropdown-item" href="{{ route('business-units.show', $businessUnit) }}">
                                        <i class="fas fa-eye me-2 text-info"></i>View Details
                                    </a>
                                </li>
                                <li>
                                    <a class="dropdown-item" href="{{ route('business-units.edit', $businessUnit) }}">
                                        <i class="fas fa-edit me-2 text-warning"></i>Edit Unit
                                    </a>
                                </li>
                               
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <form action="{{ route('business-units.destroy', $businessUnit) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this business unit? This will also remove all associated influencer rates.')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="dropdown-item text-danger">
                                            <i class="fas fa-trash me-2"></i>Delete Unit
                                        </button>
                                    </form>
                                </li>
                            </ul>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center py-5">
                        <div class="py-4">
                            <i class="fas fa-building fa-4x text-muted mb-3" style="opacity: 0.3;"></i>
                            <h5 class="text-muted mb-3">No Business Units Found</h5>
                            <p class="text-muted mb-4">Start organizing your company by adding your first business unit.</p>
                            <a href="{{ route('business-units.create') }}" class="action-btn">
                                <i class="fas fa-plus me-2"></i>Add First Business Unit
                            </a>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    
    @if($businessUnits->hasPages())
    <div class="px-4 py-3 border-top">
        <div class="d-flex justify-content-between align-items-center">
            <div class="text-muted">
                Showing {{ $businessUnits->firstItem() }} to {{ $businessUnits->lastItem() }} of {{ $businessUnits->total() }} business units
            </div>
            <div>
                {{ $businessUnits->links() }}
            </div>
        </div>
    </div>
    @endif
</div>
@endsection

@push('scripts')
<script>
$(document).ready(function() {
    // Search functionality
    $('#searchBusinessUnits').on('keyup', function() {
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