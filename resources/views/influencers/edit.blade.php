{{-- File: resources/views/influencers/edit.blade.php --}}
@extends('home.home')

@section('title', 'Edit ' . $influencer->name . ' - Influencers')
@section('page-title', 'Edit Influencer')

@section('content')
<div class="row justify-content-center">
    <div class="col-xl-6">
        <!-- Header Card -->
        <div class="text-center mb-4">
            <div class="d-inline-flex align-items-center justify-content-center mb-3" 
                 style="width: 80px; height: 80px; background: linear-gradient(135deg, #f59e0b, #d97706); border-radius: 50%;">
                <i class="fas fa-edit fa-2x text-white"></i>
            </div>
            <h4 class="mb-1">Edit Influencer Details</h4>
            <p class="text-muted">Update influencer information and profile</p>
        </div>

        <!-- Current Influencer Info -->
        <div class="bg-white rounded-3 shadow-sm p-4 mb-4">
            <div class="d-flex align-items-center">
                <div class="user-avatar me-3" style="width: 50px; height: 50px; background: linear-gradient(135deg, #f59e0b, #d97706);">
                    {{ substr($influencer->name, 0, 1) }}
                </div>
                <div>
                    <h6 class="mb-1">Current Influencer</h6>
                    <p class="text-muted mb-0">{{ $influencer->name }}</p>
                </div>
                <div class="ms-auto">
                    <div class="d-flex gap-2">
                        <span class="badge bg-success">{{ $influencer->influencerRates->count() }} Campaigns</span>
                        <span class="badge bg-info">${{ number_format($influencer->influencerRates->sum('total_amount'), 0) }} Earned</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Edit Form -->
        <div class="bg-white rounded-3 shadow-sm p-4">
            <form action="{{ route('influencers.update', $influencer) }}" method="POST">
                @csrf
                @method('PUT')
                
                <div class="mb-4">
                    <label for="name" class="form-label fw-semibold">
                        <i class="fas fa-user text-warning me-2" style="color: #f59e0b;"></i>Influencer Name *
                    </label>
                    <input type="text" 
                           class="form-control form-control-lg @error('name') is-invalid @enderror" 
                           id="name" 
                           name="name" 
                           value="{{ old('name', $influencer->name) }}" 
                           placeholder="Enter influencer name" 
                           required
                           style="border-radius: 0.75rem;">
                    @error('name')
                        <div class="invalid-feedback">
                            <i class="fas fa-exclamation-circle me-1"></i>{{ $message }}
                        </div>
                    @enderror
                    <div class="form-text">
                        <i class="fas fa-info-circle text-info me-1"></i>
                        Changing the name will update it across all campaigns and earnings records
                    </div>
                </div>

                <div class="d-flex gap-3 mt-4 pt-3">
                    <button type="submit" class="action-btn flex-fill justify-content-center" style="background: linear-gradient(135deg, #f59e0b, #d97706);">
                        <i class="fas fa-save me-2"></i>Update Influencer
                    </button>
                    <a href="{{ route('influencers.show', $influencer) }}" class="btn btn-outline-secondary flex-fill text-center">
                        <i class="fas fa-times me-2"></i>Cancel
                    </a>
                </div>
            </form>
        </div>

        <!-- Warning Cards -->
        <div class="row g-3 mt-4">
            <div class="col-md-6">
                <div class="card border-warning">
                    <div class="card-body text-center p-4">
                        <i class="fas fa-exclamation-triangle fa-2x text-warning mb-3"></i>
                        <h6 class="card-title">Impact Warning</h6>
                        <p class="card-text small text-muted mb-0">Changes will affect {{ $influencer->influencerRates->count() }} campaigns and ${{ number_format($influencer->influencerRates->sum('total_amount'), 2) }} in earnings.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card border-danger">
                    <div class="card-body text-center p-4">
                        <i class="fas fa-trash fa-2x text-danger mb-3"></i>
                        <h6 class="card-title">Delete Influencer</h6>
                        <button class="btn btn-sm btn-outline-danger" onclick="confirmDelete()">
                            Delete Influencer
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Influencer Statistics -->
        <div class="bg-white rounded-3 shadow-sm p-4 mt-4">
            <h6 class="mb-3">
                <i class="fas fa-chart-line text-success me-2"></i>
                Performance Summary
            </h6>
            
            <div class="row text-center">
                <div class="col-3">
                    <div class="border-end">
                        <div class="fw-bold text-primary">{{ $influencer->influencerRates->count() }}</div>
                        <small class="text-muted">Campaigns</small>
                    </div>
                </div>
                <div class="col-3">
                    <div class="border-end">
                        <div class="fw-bold text-success">${{ number_format($influencer->influencerRates->sum('total_amount'), 0) }}</div>
                        <small class="text-muted">Earnings</small>
                    </div>
                </div>
                <div class="col-3">
                    <div class="border-end">
                        <div class="fw-bold text-warning">{{ $influencer->influencerRates->pluck('brand_id')->unique()->count() }}</div>
                        <small class="text-muted">Brands</small>
                    </div>
                </div>
                <div class="col-3">
                    <div class="fw-bold text-info">
                        @if($influencer->influencerRates->count() > 0)
                            ${{ number_format($influencer->influencerRates->avg('total_amount'), 0) }}
                        @else
                            $0
                        @endif
                    </div>
                    <small class="text-muted">Avg Value</small>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Delete Confirmation Modal -->
<div class="modal fade" id="deleteModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header border-0">
                <h5 class="modal-title">
                    <i class="fas fa-exclamation-triangle text-danger me-2"></i>
                    Confirm Influencer Deletion
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="text-center mb-4">
                    <div class="user-avatar mx-auto mb-3" style="width: 60px; height: 60px; background: linear-gradient(135deg, #ef4444, #dc2626);">
                        <i class="fas fa-trash fa-lg text-white"></i>
                    </div>
                    <h6>Delete "{{ $influencer->name }}"?</h6>
                    <p class="text-muted">This action cannot be undone and will:</p>
                </div>
                
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        <li>Remove {{ $influencer->influencerRates->count() }} campaign records</li>
                        <li>Delete ${{ number_format($influencer->influencerRates->sum('total_amount'), 2) }} in earnings tracking</li>
                        <li>Remove all associated performance data</li>
                    </ul>
                </div>
                
                <div class="form-check mb-3">
                    <input class="form-check-input" type="checkbox" id="confirmDelete">
                    <label class="form-check-label text-danger" for="confirmDelete">
                        I understand this action is permanent and cannot be undone
                    </label>
                </div>
            </div>
            <div class="modal-footer border-0">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">
                    <i class="fas fa-times me-2"></i>Cancel
                </button>
                <form action="{{ route('influencers.destroy', $influencer) }}" method="POST" class="d-inline">
                    @csrf @method('DELETE')
                    <button type="submit" class="btn btn-danger" id="deleteBtn" disabled>
                        <i class="fas fa-trash me-2"></i>Delete Influencer
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Form validation and feedback
    const nameInput = document.getElementById('name');
    const form = document.querySelector('form');
    const originalName = '{{ $influencer->name }}';
    
    nameInput.addEventListener('input', function() {
        if (this.value.length > 0 && this.value !== originalName) {
            this.style.borderColor = '#f59e0b';
            this.style.boxShadow = '0 0 0 0.2rem rgba(245, 158, 11, 0.25)';
        } else if (this.value === originalName) {
            this.style.borderColor = '#6b7280';
            this.style.boxShadow = '';
        } else {
            this.style.borderColor = '';
            this.style.boxShadow = '';
        }
    });

    // Form submission
    form.addEventListener('submit', function() {
        const submitBtn = this.querySelector('button[type="submit"]');
        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Updating Influencer...';
        submitBtn.disabled = true;
    });

    // Delete confirmation
    const confirmCheckbox = document.getElementById('confirmDelete');
    const deleteBtn = document.getElementById('deleteBtn');
    
    confirmCheckbox.addEventListener('change', function() {
        deleteBtn.disabled = !this.checked;
    });
});

function confirmDelete() {
    const modal = new bootstrap.Modal(document.getElementById('deleteModal'));
    modal.show();
}
</script>
@endpush

@push('styles')
<style>
.form-control:focus {
    border-color: #f59e0b;
    box-shadow: 0 0 0 0.2rem rgba(245, 158, 11, 0.25);
}

.card {
    transition: transform 0.3s ease;
}

.card:hover {
    transform: translateY(-2px);
}

.border-end {
    border-right: 1px solid #e5e7eb !important;
}

.modal-content {
    border-radius: 1rem;
    border: none;
}

.alert {
    border-radius: 0.75rem;
}
</style>
@endpush