{{-- File: resources/views/influencers/index.blade.php --}}
@extends('home.home')

@section('title', 'Influencers - Influence Hub')
@section('page-title', 'Influencers')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="mb-1">Content Creators</h4>
        <p class="text-muted mb-0">Manage your influencer network and partnerships</p>
    </div>
    <a href="{{ route('influencers.create') }}" class="action-btn" style="background: linear-gradient(135deg, #f59e0b, #d97706);">
        <i class="fas fa-plus me-2"></i>Add New Influencer
    </a>
</div>

<!-- Stats Row -->
<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="stat-card" style="border-left-color: #f59e0b;">
            <div class="stat-icon" style="color: #f59e0b;">
                <i class="fas fa-users"></i>
            </div>
            <div class="stat-number" style="color: #f59e0b;">{{ $influencers->total() }}</div>
            <div class="stat-label">Total Influencers</div>
        </div>
    </div>
    
    <div class="col-md-4">
        <div class="stat-card info">
            <div class="stat-icon">
                <i class="fas fa-bullhorn"></i>
            </div>
            <div class="stat-number text-info">{{ $influencers->sum('campaigns_count') }}</div>
            <div class="stat-label">Total Campaigns</div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stat-card danger">
            
            <div class="stat-number text-danger"><strong>৳</strong>{{ number_format($influencers->sum('total_earnings'), 0) }}</div>
            <div class="stat-label">Total Earnings</div>
        </div>
    </div>
</div>

<div class="bg-white rounded-3 shadow-sm">
    <div class="p-4 border-bottom">
        <div class="row align-items-center">
            <div class="col-md-6">
                <h5 class="mb-0">
                    <i class="fas fa-users text-warning me-2" style="color: #f59e0b;"></i>
                    All Influencers
                </h5>
            </div>
            <div class="col-md-6 text-end">
                <form method="GET" action="{{ route('influencers.index') }}" class="input-group" style="max-width: 360px; margin-left: auto;">
                    <span class="input-group-text">
                        <i class="fas fa-search"></i>
                    </span>
                    <input type="text" name="search" value="{{ request('search') }}" class="form-control" placeholder="Search influencers..." id="searchInfluencers">
                    <button type="submit" class="btn btn-primary">Search</button>
                    @if(request('search'))
                        <a href="{{ route('influencers.index') }}" class="btn btn-outline-secondary">Clear</a>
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
                    <th class="border-0 fw-semibold">Influencer Name</th>
                    <th class="border-0 fw-semibold">Active Campaigns</th>
                    <th class="border-0 fw-semibold">Total Earnings</th>
                    <th class="border-0 fw-semibold">Avg. Campaign Value</th>
                    <th class="border-0 fw-semibold">Last Activity</th>
                    <th class="border-0 fw-semibold">Created Date</th>
                    <th class="border-0 fw-semibold">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($influencers as $influencer)
                <tr>
                    <td>{{ $loop->iteration + ($influencers->currentPage() - 1) * $influencers->perPage() }}</td>
                    <td>
                        <div class="d-flex align-items-center">
                            <div class="user-avatar me-3" style="background: linear-gradient(135deg, #f59e0b, #d97706); width: 40px; height: 40px;">
                                {{ substr($influencer->name, 0, 1) }}
                            </div>
                            <div>
                                <div class="fw-semibold">{{ $influencer->name }}</div>
                                {{-- <small class="text-muted">Content Creator</small> --}}
                            </div>
                        </div>
                    </td>
                    <td>
                        @if($influencer->influencerRates->count() > 0)
                            <div class="d-flex flex-wrap gap-1">
                                @foreach($influencer->influencerRates->pluck('campaign')->unique('id')->take(2) as $campaign)
                                    <span class="badge" style="background: linear-gradient(135deg, #6366f1, #8b5cf6); color: white; font-size: 0.75rem;">
                                        {{ $campaign->name }}
                                    </span>
                                @endforeach
                                @if($influencer->influencerRates->pluck('campaign_id')->unique()->count() > 2)
                                    <span class="badge bg-secondary">+{{ $influencer->influencerRates->pluck('campaign_id')->unique()->count() - 2 }} more</span>
                                @endif
                            </div>
                        @else
                            <span class="text-muted">No campaigns yet</span>
                        @endif
                    </td>
                    <td>
                        @if($influencer->influencerRates->sum('total_amount') > 0)
                            <span class="fw-bold text-success">
                                {{ number_format($influencer->influencerRates->sum('total_amount'), 2) }}
                            </span>
                        @else
                            <span class="text-muted"><strong>৳</strong>0.00</span>
                        @endif
                    </td>
                    <td>
                        @if($influencer->influencerRates->count() > 0)
                            <span class="text-info fw-semibold">
                                <strong>৳</strong>{{ number_format($influencer->influencerRates->avg('total_amount'), 2) }}
                            </span>
                        @else
                            <span class="text-muted">-</span>
                        @endif
                    </td>
                    <td>
                        @if($influencer->influencerRates->count() > 0)
                            <span class="text-muted">{{ $influencer->influencerRates->sortByDesc('created_at')->first()->created_at->diffForHumans() }}</span>
                        @else
                            <span class="text-muted">No activity</span>
                        @endif
                    </td>
                    <td>
                        <span class="text-muted">{{ $influencer->created_at->format('M d, Y') }}</span>
                        <br>
                        <small class="text-muted">{{ $influencer->created_at->diffForHumans() }}</small>
                    </td>
                    <td>
                        <div class="dropdown">
                            <button class="btn btn-sm btn-outline-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown">
                                <i class="fas fa-cog me-1"></i>Actions
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li>
                                    <a class="dropdown-item" href="{{ route('influencers.show', $influencer) }}">
                                        <i class="fas fa-eye me-2 text-info"></i>View Profile
                                    </a>
                                </li>
                                <li>
                                    <a class="dropdown-item" href="{{ route('influencers.edit', $influencer) }}">
                                        <i class="fas fa-edit me-2 text-warning"></i>Edit Details
                                    </a>
                                </li>
                                <li>
                                    <a class="dropdown-item" href="{{ route('influencer-rates.create') }}?influencer={{ $influencer->id }}">
                                        <i class="fas fa-plus me-2 text-success"></i>Add Campaign
                                    </a>
                                </li>
                                @if($influencer->influencerRates->count() > 0)
                                <li>
                                    <a class="dropdown-item" href="{{ route('influencer-rates.filter.influencer', $influencer) }}">
                                        <i class="fas fa-chart-line me-2 text-primary"></i>View Campaigns
                                    </a>
                                </li>
                                @endif
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <form action="{{ route('influencers.destroy', $influencer) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this influencer? This will also remove all associated campaign data.')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="dropdown-item text-danger">
                                            <i class="fas fa-trash me-2"></i>Delete Influencer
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
                            <i class="fas fa-users fa-4x text-muted mb-3" style="opacity: 0.3;"></i>
                            <h5 class="text-muted mb-3">No Influencers Found</h5>
                            <p class="text-muted mb-4">Start building your influencer network by adding your first content creator.</p>
                            <a href="{{ route('influencers.create') }}" class="action-btn" style="background: linear-gradient(135deg, #f59e0b, #d97706);">
                                <i class="fas fa-plus me-2"></i>Add First Influencer
                            </a>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    
    @if($influencers->hasPages())
    <div class="px-4 py-3 border-top">
        <div class="d-flex justify-content-between align-items-center">
            <div class="text-muted">
                Showing {{ $influencers->firstItem() }} to {{ $influencers->lastItem() }} of {{ $influencers->total() }} influencers
            </div>
            <div>
                {{ $influencers->onEachSide(1)->links('pagination::bootstrap-5') }}

            </div>
        </div>
    </div>
    @endif
</div>

<!-- Quick Insights Card -->
 @if($influencers->count() > 0)
<div class="row g-4 mt-4">
    <div class="col-xl-6">
        <div class="bg-white rounded-3 shadow-sm p-4">
            <h5 class="mb-4">
                <i class="fas fa-trophy text-warning me-2"></i>
                Top Performing Influencers
            </h5>
            
            @foreach($influencers->sortByDesc(function($influencer) {
                return $influencer->influencerRates->sum('total_amount');
            })->take(5) as $topInfluencer)
                @if($topInfluencer->influencerRates->sum('total_amount') > 0)
                <div class="d-flex justify-content-between align-items-center mb-3 p-3" style="background: #fef3c7; border-radius: 0.5rem;">
                    <div class="d-flex align-items-center">
                        <div class="user-avatar me-3" style="width: 35px; height: 35px; background: linear-gradient(135deg, #f59e0b, #d97706);">
                            {{ substr($topInfluencer->name, 0, 1) }}
                        </div>
                        <div>
                            <div class="fw-semibold">{{ $topInfluencer->name }}</div>
                            <small class="text-muted">{{ $topInfluencer->influencerRates->count() }} campaigns</small>
                        </div>
                    </div>
                    <div class="text-end">
                        <div class="fw-bold text-success"><strong>৳</strong>{{ number_format($topInfluencer->influencerRates->sum('total_amount'), 0) }}</div>
                        <small class="text-muted">total earnings</small>
                    </div>
                </div>
                @endif
            @endforeach
        </div>
    </div>

    <div class="col-xl-6">
        <div class="bg-white rounded-3 shadow-sm p-4">
            <h5 class="mb-4">
                <i class="fas fa-clock text-info me-2"></i>
                Recent Additions
            </h5>
            
            @foreach($influencers->sortByDesc('created_at')->take(5) as $recentInfluencer)
            <div class="d-flex justify-content-between align-items-center mb-3 p-3" style="background: #f0f9ff; border-radius: 0.5rem;">
                <div class="d-flex align-items-center">
                    <div class="user-avatar me-3" style="width: 35px; height: 35px; background: linear-gradient(135deg, #06b6d4, #0891b2);">
                        {{ substr($recentInfluencer->name, 0, 1) }}
                    </div>
                    <div>
                        <div class="fw-semibold">{{ $recentInfluencer->name }}</div>
                        <small class="text-muted">{{ $recentInfluencer->created_at->diffForHumans() }}</small>
                    </div>
                </div>
                <div class="text-end">
                    @if($recentInfluencer->influencerRates->count() > 0)
                        <span class="badge bg-success">{{ $recentInfluencer->influencerRates->count() }} campaigns</span>
                    @else
                        <span class="badge bg-secondary">New</span>
                    @endif
                </div>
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
    $('#searchInfluencers').on('keyup', function() {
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