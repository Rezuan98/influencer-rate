{{-- File: resources/views/agencies/index.blade.php --}}
@extends('home.home')

@section('title', 'Agencies - Influence Hub')
@section('page-title', 'Agencies')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="mb-1">Partner Agencies</h4>
        <p class="text-muted mb-0">Manage your marketing agency partnerships</p>
    </div>
    <a href="{{ route('agencies.create') }}" class="action-btn">
        <i class="fas fa-plus me-2"></i>Add New Agency
    </a>
</div>

<!-- Stats Row -->
<div class="row g-3 mb-4">
    <div class="col-md-6">
        <div class="stat-card" style="border-left-color: #8b5cf6;">
            <div class="stat-icon" style="color: #8b5cf6;">
                <i class="fas fa-handshake"></i>
            </div>
            <div class="stat-number" style="color: #8b5cf6;">{{ $agencies->total() }}</div>
            <div class="stat-label">Total Agencies</div>
        </div>
    </div>
    
    
    <div class="col-md-6">
        <div class="stat-card info">
            <div class="stat-icon">
                <i class="fas fa-dollar-sign"></i>
            </div>
            <div class="stat-number text-info"><strong>৳</strong>{{ number_format($agencies->sum('total_budget'), 0) }}</div>
            <div class="stat-label">Total Budget Managed</div>
        </div>
    </div>
</div>

<div class="bg-white rounded-3 shadow-sm">
    <div class="p-4 border-bottom">
        <div class="row align-items-center">
            <div class="col-md-6">
                <h5 class="mb-0">
                    <i class="fas fa-handshake text-purple me-2" style="color: #8b5cf6;"></i>
                    All Agencies
                </h5>
            </div>
            <div class="col-md-6 text-end">
                <div class="input-group" style="max-width: 300px; margin-left: auto;">
                    <span class="input-group-text">
                        <i class="fas fa-search"></i>
                    </span>
                    <input type="text" class="form-control" placeholder="Search agencies..." id="searchAgencies">
                </div>
            </div>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th class="border-0 fw-semibold">#</th>
                    <th class="border-0 fw-semibold">Agency Name</th>
                    <th class="border-0 fw-semibold">Brand Connected</th>
                    <th class="border-0 fw-semibold"> Campaigns</th>
                    <th class="border-0 fw-semibold">Total Spending</th>
                    {{-- <th class="border-0 fw-semibold">Created Date</th> --}}
                    <th class="border-0 fw-semibold">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($agencies as $agency)
                <tr>
                    <td>{{ $loop->iteration + ($agencies->currentPage() - 1) * $agencies->perPage() }}</td>
                    <td>
                        <div class="d-flex align-items-center">
                            <div class="user-avatar me-3" style="background: linear-gradient(135deg, #8b5cf6, #a855f7); width: 40px; height: 40px;">
                                {{ substr($agency->name, 0, 1) }}
                            </div>
                            <div>
                                <div class="fw-semibold">{{ $agency->name }}</div>
                                {{-- <small class="text-muted">Agency Partner</small> --}}
                            </div>
                        </div>
                    </td>
                    <td>
    @if($agency->activeBrands->count() > 0)
        <div class="d-flex flex-wrap gap-1">
            @foreach($agency->activeBrands->take(3) as $brand)
                <span class="badge" style="background: linear-gradient(135deg, #10b981, #059669); color: white; font-size: 0.75rem;">
                    {{ $brand->name }}
                </span>
            @endforeach
            @if($agency->activeBrands->count() > 3)
                <span class="badge bg-secondary">+{{ $agency->activeBrands->count() - 3 }} more</span>
            @endif
        </div>
    @else
        <span class="text-muted">No brands yet</span>
    @endif
</td>
                    <td>
                        <span class="badge bg-primary rounded-pill">
                            {{ $agency->influencerRates->pluck('campaign_id')->unique()->count() }} campaigns
                        </span>
                    </td>
                    <td>
                        @if($agency->influencerRates->sum('total_amount') > 0)
                            <span class="fw-bold text-success">
                                <strong>৳</strong>{{ number_format($agency->influencerRates->sum('total_amount'), 2) }}
                            </span>
                        @else
                            <span class="text-muted"><strong>৳</strong>0.00</span>
                        @endif
                    </td>
                    {{-- <td>
                        <span class="text-muted">{{ $agency->created_at->format('M d, Y') }}</span>
                        <br>
                        <small class="text-muted">{{ $agency->created_at->diffForHumans() }}</small>
                    </td> --}}
                    <td>
                        <div class="dropdown">
                            <button class="btn btn-sm btn-outline-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown">
                                Actions
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li>
                                    <a class="dropdown-item" href="{{ route('agencies.show', $agency) }}">
                                        <i class="fas fa-eye me-2 text-info"></i>View Details
                                    </a>
                                </li>
                                <li>
                                    <a class="dropdown-item" href="{{ route('agencies.edit', $agency) }}">
                                        <i class="fas fa-edit me-2 text-warning"></i>Edit Agency
                                    </a>
                                </li>
                              
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <form action="{{ route('agencies.destroy', $agency) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this agency? This will also remove all associated influencer rates.')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="dropdown-item text-danger">
                                            <i class="fas fa-trash me-2"></i>Delete Agency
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
                            <i class="fas fa-handshake fa-4x text-muted mb-3" style="opacity: 0.3;"></i>
                            <h5 class="text-muted mb-3">No Agencies Found</h5>
                            <p class="text-muted mb-4">Start building your agency network by adding your first partner agency.</p>
                            <a href="{{ route('agencies.create') }}" class="action-btn">
                                <i class="fas fa-plus me-2"></i>Add First Agency
                            </a>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    
    @if($agencies->hasPages())
    <div class="px-4 py-3 border-top">
        <div class="d-flex justify-content-between align-items-center">
            <div class="text-muted">
                Showing {{ $agencies->firstItem() }} to {{ $agencies->lastItem() }} of {{ $agencies->total() }} agencies
            </div>
            <div>
                {{ $agencies->links() }}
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
    $('#searchAgencies').on('keyup', function() {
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