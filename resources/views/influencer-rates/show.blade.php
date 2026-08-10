{{-- File: resources/views/influencer-rates/show.blade.php --}}
@extends('home.home')

@section('title', $influencerRate->influencer->name . ' - ' . $influencerRate->campaign->name . ' Rate')
@section('page-title', 'Influencer Rate Details')

@section('content')
<!-- Rate Header -->
<div class="bg-white rounded-3 shadow-sm p-4 mb-4">
    <div class="row align-items-center">
        <div class="col-md-8">
            <div class="d-flex align-items-center">
                <div class="user-avatar me-4" style="width: 60px; height: 60px; font-size: 1.5rem; background: linear-gradient(135deg, #06b6d4, #0891b2);">
                    <i class="fas fa-money-bill-wave"></i>
                </div>
                <div>
                    <h3 class="mb-1">{{ $influencerRate->influencer->name }} - {{ $influencerRate->campaign->name }}</h3>
                    <p class="text-muted mb-2">Influencer Rate Agreement</p>
                    <div class="d-flex gap-3">
                        <span class="badge bg-success"><strong>৳</strong>{{ number_format($influencerRate->total_amount, 2) }}</span>
                        <span class="badge bg-info">{{ $influencerRate->created_at->format('M d, Y') }}</span>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4 text-md-end">
            <div class="d-flex flex-column flex-md-row gap-2">
                <a href="{{ route('submissions.edit', $influencerRate) }}" class="btn btn-outline-primary">
                    <i class="fas fa-edit me-2"></i>Edit Everything
                </a>
                <div class="dropdown">
                    <button class="btn btn-outline-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown">
                        <i class="fas fa-cog me-2"></i>More Actions
                    </button>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="#" onclick="window.print()"><i class="fas fa-print me-2"></i>Print Details</a></li>
                        <li><a class="dropdown-item" href="#"><i class="fas fa-download me-2"></i>Export PDF</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <form action="{{ route('influencer-rates.destroy', $influencerRate) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this rate?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="dropdown-item text-danger">
                                    <i class="fas fa-trash me-2"></i>Delete Rate
                                </button>
                            </form>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Rate Details Cards -->
<div class="row g-4 mb-4">
    <div class="col-xl-4 col-md-6">
        <div class="stat-card danger">
            <div class="stat-icon">
                {{-- <i class="fas fa-money-bill-wave"></i> --}}
            </div>
            <div class="stat-number text-danger"><strong>৳</strong>{{ number_format($influencerRate->total_amount, 2) }}</div>
            <div class="stat-label">Total Amount</div>
        </div>
    </div>
    
   
    
    <div class="col-xl-4 col-md-6">
        <div class="stat-card warning">
            <div class="stat-icon">
                <i class="fas fa-user-check"></i>
            </div>
            <div class="stat-number text-warning">{{ $influencerRate->influencer->influencerRates->count() }}</div>
            <div class="stat-label">Influencer's Total Campaigns</div>
        </div>
    </div>
    
    <div class="col-xl-4 col-md-6">
        <div class="stat-card info">
            <div class="stat-icon">
                <i class="fas fa-bullhorn"></i>
            </div>
            <div class="stat-number text-info">{{ $influencerRate->campaign->influencerRates->count() }}</div>
            <div class="stat-label">Campaign Participants</div>
        </div>
    </div>
</div>

<div class="row g-4">
    <!-- Campaign & Partnership Details -->
    <div class="col-xl-8">
        <div class="bg-white rounded-3 shadow-sm p-4 mb-4">
            <h5 class="mb-4">
                <i class="fas fa-handshake text-primary me-2"></i>
                Partnership Details
            </h5>
            
            <div class="row g-4">
                <div class="col-md-6">
                    <div class="border rounded-3 p-3" style="background: linear-gradient(135deg, #f0fdf4, #dcfce7);">
                        <div class="d-flex align-items-center mb-3">
                            <div class="user-avatar me-3" style="width: 45px; height: 45px; background: linear-gradient(135deg, #f59e0b, #d97706);">
                                {{ substr($influencerRate->influencer->name, 0, 1) }}
                            </div>
                            <div>
                                <h6 class="mb-1">Influencer</h6>
                                <p class="mb-0">{{ $influencerRate->influencer->name }}</p>
                            </div>
                        </div>
                        <div class="small text-muted">
                            <div class="d-flex justify-content-between">
                                <span>Total Campaigns:</span>
                                <span class="fw-semibold">{{ $influencerRate->influencer->influencerRates->count() }}</span>
                            </div>
                            <div class="d-flex justify-content-between">
                                <span>Total Earnings:</span>
                                <span class="fw-semibold text-success"><strong>৳</strong>{{ number_format($influencerRate->influencer->influencerRates->sum('total_amount'), 2) }}</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="border rounded-3 p-3" style="background: linear-gradient(135deg, #f0f9ff, #dbeafe);">
                        <div class="d-flex align-items-center mb-3">
                            <div class="user-avatar me-3" style="width: 45px; height: 45px; background: linear-gradient(135deg, #06b6d4, #0891b2);">
                                {{ substr($influencerRate->campaign->name, 0, 1) }}
                            </div>
                            <div>
                                <h6 class="mb-1">Campaign</h6>
                                <p class="mb-0">{{ $influencerRate->campaign->name }}</p>
                            </div>
                        </div>
                        <div class="small text-muted">
                            <div class="d-flex justify-content-between">
                                <span>Total Participants:</span>
                                <span class="fw-semibold">{{ $influencerRate->campaign->influencerRates->count() }}</span>
                            </div>
                            <div class="d-flex justify-content-between">
                                <span>Campaign Budget:</span>
                                <span class="fw-semibold text-info"><strong>৳</strong>{{ number_format($influencerRate->campaign->influencerRates->sum('total_amount'), 2) }}</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="border rounded-3 p-3" style="background: linear-gradient(135deg, #fefce8, #fef3c7);">
                        <div class="d-flex align-items-center mb-3">
                            <div class="user-avatar me-3" style="width: 45px; height: 45px; background: linear-gradient(135deg, #10b981, #059669);">
                                {{ substr($influencerRate->brand->name, 0, 1) }}
                            </div>
                            <div>
                                <h6 class="mb-1">Brand</h6>
                                <p class="mb-0">{{ $influencerRate->brand->name }}</p>
                            </div>
                        </div>
                        <div class="small text-muted">
                            <div class="d-flex justify-content-between">
                                <span>Brand Campaigns:</span>
                                <span class="fw-semibold">{{ $influencerRate->brand->influencerRates->count() }}</span>
                            </div>
                            <div class="d-flex justify-content-between">
                                <span>Brand Budget:</span>
                                <span class="fw-semibold text-success"><strong>৳</strong>{{ number_format($influencerRate->brand->influencerRates->sum('total_amount'), 2) }}</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="border rounded-3 p-3" style="background: linear-gradient(135deg, #faf5ff, #e9d5ff);">
                        <div class="d-flex align-items-center mb-3">
                            <div class="user-avatar me-3" style="width: 45px; height: 45px; background: linear-gradient(135deg, #8b5cf6, #a855f7);">
                                {{ substr($influencerRate->agency->name, 0, 1) }}
                            </div>
                            <div>
                                <h6 class="mb-1">Agency</h6>
                                <p class="mb-0">{{ $influencerRate->agency->name }}</p>
                            </div>
                        </div>
                        <div class="small text-muted">
                            <div class="d-flex justify-content-between">
                                <span>Agency Campaigns:</span>
                                <span class="fw-semibold">{{ $influencerRate->agency->influencerRates->count() }}</span>
                            </div>
                            <div class="d-flex justify-content-between">
                                <span>Agency Budget:</span>
                                <span class="fw-semibold" style="color: #8b5cf6;"><strong>৳</strong>{{ number_format($influencerRate->agency->influencerRates->sum('total_amount'), 2) }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Content Overview -->
        <div class="bg-white rounded-3 shadow-sm p-4">
            <h5 class="mb-4">
                <i class="fas fa-file-alt text-secondary me-2"></i>
                Content Overview
            </h5>
            
            <div class="bg-light rounded-3 p-4">
                <div class="content-overview">
                    {!! nl2br(e($influencerRate->content_overview)) !!}
                </div>
            </div>
        </div>
    </div>

    <!-- Additional Information -->
    <div class="col-xl-4">
        <!-- Business Unit Info -->
        <div class="bg-white rounded-3 shadow-sm p-4 mb-4">
            <h6 class="mb-3">
                <i class="fas fa-building text-primary me-2"></i>
                Business Unit
            </h6>
            <div class="d-flex align-items-center p-3" style="background: #f0f9ff; border-radius: 0.5rem;">
                <div class="user-avatar me-3" style="width: 40px; height: 40px; background: linear-gradient(135deg, #6366f1, #8b5cf6);">
                    {{ substr($influencerRate->businessUnit->name, 0, 1) }}
                </div>
                <div>
                    <div class="fw-semibold">{{ $influencerRate->businessUnit->name }}</div>
                    <small class="text-muted">{{ $influencerRate->businessUnit->influencerRates->count() }} total campaigns</small>
                </div>
            </div>
        </div>

        <!-- Timeline -->
        <div class="bg-white rounded-3 shadow-sm p-4 mb-4">
            <h6 class="mb-3">
                <i class="fas fa-clock text-info me-2"></i>
                Timeline
            </h6>
            
            <div class="timeline">
                <div class="timeline-item">
                    <div class="timeline-marker bg-success"></div>
                    <div class="timeline-content">
                        <h6 class="mb-1">Rate Created</h6>
                        <p class="text-muted mb-0">{{ $influencerRate->created_at->format('F d, Y \a\t h:i A') }}</p>
                        <small class="text-success">{{ $influencerRate->created_at->diffForHumans() }}</small>
                    </div>
                </div>
                
                @if($influencerRate->updated_at != $influencerRate->created_at)
                <div class="timeline-item">
                    <div class="timeline-marker bg-warning"></div>
                    <div class="timeline-content">
                        <h6 class="mb-1">Last Updated</h6>
                        <p class="text-muted mb-0">{{ $influencerRate->updated_at->format('F d, Y \a\t h:i A') }}</p>
                        <small class="text-warning">{{ $influencerRate->updated_at->diffForHumans() }}</small>
                    </div>
                </div>
                @endif
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="bg-white rounded-3 shadow-sm p-4">
            <h6 class="mb-3">
                <i class="fas fa-bolt text-warning me-2"></i>
                Quick Actions
            </h6>
            
            <div class="d-grid gap-2">
                <a href="{{ route('influencers.show', $influencerRate->influencer) }}" class="btn btn-outline-warning">
                    <i class="fas fa-user me-2"></i>View Influencer Profile
                </a>
                <a href="{{ route('campaigns.show', $influencerRate->campaign) }}" class="btn btn-outline-info">
                    <i class="fas fa-bullhorn me-2"></i>View Campaign Details
                </a>
                <a href="{{ route('brands.show', $influencerRate->brand) }}" class="btn btn-outline-success">
                    <i class="fas fa-tags me-2"></i>View Brand Profile
                </a>
                <a href="{{ route('agencies.show', $influencerRate->agency) }}" class="btn btn-outline-secondary">
                    <i class="fas fa-handshake me-2"></i>View Agency Profile
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Related Rates -->
@php
    // Get related rates from the same campaign or same influencer (excluding current rate)
    $relatedRates = \App\Models\InfluencerRate::where(function($query) use ($influencerRate) {
        $query->where('campaign_id', $influencerRate->campaign_id)
              ->orWhere('influencer_id', $influencerRate->influencer_id);
    })
    ->where('id', '!=', $influencerRate->id)
    ->with(['influencer', 'campaign'])
    ->latest()
    ->limit(6)
    ->get();
@endphp

@if($relatedRates->count() > 0)
<div class="bg-white rounded-3 shadow-sm p-4 mt-4">
    <h5 class="mb-4">
        <i class="fas fa-link text-primary me-2"></i>
        Related Rates
    </h5>
    
    <div class="row g-3">
        @foreach($relatedRates as $relatedRate)
            <div class="col-md-6 col-lg-4">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body p-3">
                        <div class="d-flex align-items-center mb-2">
                            <div class="user-avatar me-2" style="width: 30px; height: 30px; font-size: 0.8rem; background: linear-gradient(135deg, #f59e0b, #d97706);">
                                {{ substr($relatedRate->influencer->name, 0, 1) }}
                            </div>
                            <div class="flex-grow-1">
                                <h6 class="card-title mb-1 small">{{ $relatedRate->influencer->name }}</h6>
                                <small class="text-muted">{{ $relatedRate->campaign->name }}</small>
                            </div>
                        </div>
                        
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="fw-bold text-success"><strong>৳</strong>{{ number_format($relatedRate->total_amount, 2) }}</span>
                            <a href="{{ route('influencer-rates.show', $relatedRate) }}" class="btn btn-sm btn-outline-primary">
                                <i class="fas fa-eye"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>
@endif

<!-- Deliverables & Performance -->
<div class="bg-white rounded-3 shadow-sm p-4 mt-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h5 class="mb-0"><i class="fas fa-photo-video text-success me-2"></i>Deliverables &amp; Performance</h5>
        <button class="btn btn-sm btn-primary" type="button" data-bs-toggle="collapse" data-bs-target="#addDeliverableForm">
            <i class="fas fa-plus me-1"></i>Add Deliverable
        </button>
    </div>

    <div class="collapse mb-4" id="addDeliverableForm">
        <form action="{{ route('deliverables.store', $influencerRate) }}" method="POST" class="border rounded-3 p-3">
            @csrf
            <div class="row g-2">
                <div class="col-md-3">
                    <label class="form-label small mb-1">Title</label>
                    <input type="text" name="title" class="form-control form-control-sm" placeholder="Content 1 — Facebook" required>
                </div>
                <div class="col-md-2">
                    <label class="form-label small mb-1">Type</label>
                    <input type="text" name="type" class="form-control form-control-sm" placeholder="Reel / Static / Review" required>
                </div>
                <div class="col-md-2">
                    <label class="form-label small mb-1">Platform</label>
                    <select name="platform" class="form-select form-select-sm">
                        <option value="">-</option>
                        <option value="facebook">Facebook</option>
                        <option value="instagram">Instagram</option>
                        <option value="tiktok">TikTok</option>
                        <option value="youtube">YouTube</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label small mb-1">Status</label>
                    <select name="status" class="form-select form-select-sm" required>
                        <option value="pending">Pending</option>
                        <option value="in_progress">In Progress</option>
                        <option value="submitted">Submitted</option>
                        <option value="published">Published</option>
                        <option value="rejected">Rejected</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label small mb-1">Content URL</label>
                    <input type="url" name="content_url" class="form-control form-control-sm" placeholder="https://...">
                </div>
                <div class="col-md-2">
                    <label class="form-label small mb-1">Views</label>
                    <input type="number" name="views" class="form-control form-control-sm" min="0">
                </div>
                <div class="col-md-2">
                    <label class="form-label small mb-1">Reach</label>
                    <input type="number" name="reach" class="form-control form-control-sm" min="0">
                </div>
                <div class="col-md-2">
                    <label class="form-label small mb-1">Likes</label>
                    <input type="number" name="likes" class="form-control form-control-sm" min="0">
                </div>
                <div class="col-md-2">
                    <label class="form-label small mb-1">Comments</label>
                    <input type="number" name="comments" class="form-control form-control-sm" min="0">
                </div>
                <div class="col-md-2">
                    <label class="form-label small mb-1">Shares</label>
                    <input type="number" name="shares" class="form-control form-control-sm" min="0">
                </div>
                <div class="col-md-2">
                    <label class="form-label small mb-1">Published Date</label>
                    <input type="date" name="published_at" class="form-control form-control-sm">
                </div>
                <div class="col-12">
                    <button type="submit" class="btn btn-sm btn-success"><i class="fas fa-save me-1"></i>Save Deliverable</button>
                </div>
            </div>
        </form>
    </div>

    @if($influencerRate->deliverables->count() > 0)
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="border-0 fw-semibold">Content</th>
                        <th class="border-0 fw-semibold">Platform</th>
                        <th class="border-0 fw-semibold">Type</th>
                        <th class="border-0 fw-semibold">Status</th>
                        <th class="border-0 fw-semibold">Views</th>
                        <th class="border-0 fw-semibold">Likes</th>
                        <th class="border-0 fw-semibold">Comments</th>
                        <th class="border-0 fw-semibold">Shares</th>
                        <th class="border-0 fw-semibold">Link</th>
                        <th class="border-0 fw-semibold">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($influencerRate->deliverables->sortByDesc('views') as $deliverable)
                    <tr>
                        <td class="fw-semibold">{{ $deliverable->title }}</td>
                        <td>
                            @if($deliverable->platform)
                                <i class="fab fa-{{ $deliverable->platform === 'tiktok' ? 'tiktok' : $deliverable->platform }} me-1"></i>{{ ucfirst($deliverable->platform) }}
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>
                        <td><small>{{ $deliverable->type }}</small></td>
                        <td>
                            <span class="badge bg-{{ $deliverable->status === 'published' ? 'success' : ($deliverable->status === 'rejected' ? 'danger' : 'warning') }}">
                                {{ ucfirst(str_replace('_', ' ', $deliverable->status)) }}
                            </span>
                        </td>
                        <td class="fw-semibold text-info">{{ $deliverable->views !== null ? number_format($deliverable->views) : '-' }}</td>
                        <td>{{ $deliverable->likes !== null ? number_format($deliverable->likes) : '-' }}</td>
                        <td>{{ $deliverable->comments !== null ? number_format($deliverable->comments) : '-' }}</td>
                        <td>{{ $deliverable->shares !== null ? number_format($deliverable->shares) : '-' }}</td>
                        <td>
                            @if($deliverable->content_url)
                                <a href="{{ $deliverable->content_url }}" target="_blank" class="btn btn-sm btn-outline-primary"><i class="fas fa-external-link-alt"></i></a>
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>
                        <td>
                            <form action="{{ route('deliverables.destroy', $deliverable) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this deliverable?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger"><i class="fas fa-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @else
        <p class="text-muted mb-0">No deliverables yet. Use "Add Deliverable" to record content and its performance.</p>
    @endif
</div>
@endsection

@push('styles')
<style>
    .timeline {
        position: relative;
        padding-left: 2rem;
    }
    
    .timeline::before {
        content: '';
        position: absolute;
        left: 0.75rem;
        top: 0;
        bottom: 0;
        width: 2px;
        background: #e5e7eb;
    }
    
    .timeline-item {
        position: relative;
        margin-bottom: 2rem;
    }
    
    .timeline-marker {
        position: absolute;
        left: -2rem;
        top: 0.25rem;
        width: 0.75rem;
        height: 0.75rem;
        border-radius: 50%;
        border: 2px solid white;
        box-shadow: 0 0 0 3px #e5e7eb;
    }
    
    .content-overview {
        line-height: 1.6;
        font-size: 0.95rem;
        color: #374151;
    }
    
    .card {
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
    
    .card:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(0,0,0,0.15) !important;
    }
    
    @media print {
        .btn, .dropdown {
            display: none !important;
        }
        
        .shadow-sm {
            box-shadow: none !important;
            border: 1px solid #e5e7eb !important;
        }
    }
</style>
@endpush