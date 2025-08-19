{{-- File: resources/views/influencer-rates/edit.blade.php --}}
@extends('home.home')

@section('title', 'Edit Influencer Rate - ' . $influencerRate->influencer->name)
@section('page-title', 'Edit Influencer Rate')

@section('content')
<div class="row justify-content-center">
    <div class="col-xl-10">
        <!-- Header Section -->
        <div class="text-center mb-4">
            <div class="d-inline-flex align-items-center justify-content-center mb-3" 
                 style="width: 80px; height: 80px; background: linear-gradient(135deg, #f59e0b, #d97706); border-radius: 50%;">
                <i class="fas fa-edit fa-2x text-white"></i>
            </div>
            <h4 class="mb-1">Edit Influencer Rate</h4>
            <p class="text-muted">Update campaign rate and collaboration details</p>
        </div>

        <!-- Current Rate Info -->
        <div class="bg-white rounded-3 shadow-sm p-4 mb-4">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <div class="d-flex align-items-center">
                        <div class="user-avatar me-3" style="width: 50px; height: 50px; background: linear-gradient(135deg, #06b6d4, #0891b2);">
                            <i class="fas fa-dollar-sign"></i>
                        </div>
                        <div>
                            <h6 class="mb-1">Current Rate Agreement</h6>
                            <p class="text-muted mb-1">{{ $influencerRate->influencer->name }} × {{ $influencerRate->campaign->name }}</p>
                            <div class="d-flex gap-2">
                                <span class="badge bg-success"><strong>৳</strong>{{ number_format($influencerRate->total_amount, 2) }}</span>
                                <span class="badge bg-info">{{ $influencerRate->created_at->format('M d, Y') }}</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 text-md-end">
                    <div class="text-muted small">
                        <div>Brand: <span class="fw-semibold">{{ $influencerRate->brand->name }}</span></div>
                        <div>Agency: <span class="fw-semibold">{{ $influencerRate->agency->name }}</span></div>
                        <div>Business Unit: <span class="fw-semibold">{{ $influencerRate->businessUnit->name }}</span></div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Edit Form -->
        <div class="bg-white rounded-3 shadow-sm p-5">
            <form action="{{ route('influencer-rates.update', $influencerRate) }}" method="POST" id="editRateForm">
                @csrf
                @method('PUT')
                
                <div class="row g-4">
                    <!-- Business Unit Selection -->
                    <div class="col-md-6">
                        <label for="business_unit_id" class="form-label fw-semibold">
                            <i class="fas fa-building me-2 text-primary"></i>
                            Business Unit *
                        </label>
                        <select class="form-select form-select-lg @error('business_unit_id') is-invalid @enderror" 
                                id="business_unit_id" 
                                name="business_unit_id" 
                                required>
                            <option value="">Select Business Unit</option>
                            @foreach($businessUnits as $businessUnit)
                                <option value="{{ $businessUnit->id }}" 
                                        {{ (old('business_unit_id', $influencerRate->business_unit_id) == $businessUnit->id) ? 'selected' : '' }}>
                                    {{ $businessUnit->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('business_unit_id')
                            <div class="invalid-feedback">
                                <i class="fas fa-exclamation-circle me-1"></i>{{ $message }}
                            </div>
                        @enderror
                    </div>

                    <!-- Brand Selection -->
                    <div class="col-md-6">
                        <label for="brand_id" class="form-label fw-semibold">
                            <i class="fas fa-tags me-2 text-success"></i>
                            Brand *
                        </label>
                        <select class="form-select form-select-lg @error('brand_id') is-invalid @enderror" 
                                id="brand_id" 
                                name="brand_id" 
                                required>
                            <option value="">Select Brand</option>
                            @foreach($brands as $brand)
                                <option value="{{ $brand->id }}" 
                                        {{ (old('brand_id', $influencerRate->brand_id) == $brand->id) ? 'selected' : '' }}>
                                    {{ $brand->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('brand_id')
                            <div class="invalid-feedback">
                                <i class="fas fa-exclamation-circle me-1"></i>{{ $message }}
                            </div>
                        @enderror
                    </div>

                    <!-- Agency Selection -->
                    <div class="col-md-6">
                        <label for="agency_id" class="form-label fw-semibold">
                            <i class="fas fa-handshake me-2" style="color: #8b5cf6;"></i>
                            Agency *
                        </label>
                        <select class="form-select form-select-lg @error('agency_id') is-invalid @enderror" 
                                id="agency_id" 
                                name="agency_id" 
                                required>
                            <option value="">Select Agency</option>
                            @foreach($agencies as $agency)
                                <option value="{{ $agency->id }}" 
                                        {{ (old('agency_id', $influencerRate->agency_id) == $agency->id) ? 'selected' : '' }}>
                                    {{ $agency->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('agency_id')
                            <div class="invalid-feedback">
                                <i class="fas fa-exclamation-circle me-1"></i>{{ $message }}
                            </div>
                        @enderror
                    </div>

                    <!-- Influencer Selection -->
                    <div class="col-md-6">
                        <label for="influencer_id" class="form-label fw-semibold">
                            <i class="fas fa-user me-2 text-warning"></i>
                            Influencer *
                        </label>
                        <select class="form-select form-select-lg @error('influencer_id') is-invalid @enderror" 
                                id="influencer_id" 
                                name="influencer_id" 
                                required>
                            <option value="">Select Influencer</option>
                            @foreach($influencers as $influencer)
                                <option value="{{ $influencer->id }}" 
                                        {{ (old('influencer_id', $influencerRate->influencer_id) == $influencer->id) ? 'selected' : '' }}>
                                    {{ $influencer->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('influencer_id')
                            <div class="invalid-feedback">
                                <i class="fas fa-exclamation-circle me-1"></i>{{ $message }}
                            </div>
                        @enderror
                    </div>

                    <!-- Campaign Selection -->
                    <div class="col-md-6">
                        <label for="campaign_id" class="form-label fw-semibold">
                            <i class="fas fa-bullhorn me-2 text-info"></i>
                            Campaign *
                        </label>
                        <select class="form-select form-select-lg @error('campaign_id') is-invalid @enderror" 
                                id="campaign_id" 
                                name="campaign_id" 
                                required>
                            <option value="">Select Campaign</option>
                            @foreach($campaigns as $campaign)
                                <option value="{{ $campaign->id }}" 
                                        {{ (old('campaign_id', $influencerRate->campaign_id) == $campaign->id) ? 'selected' : '' }}>
                                    {{ $campaign->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('campaign_id')
                            <div class="invalid-feedback">
                                <i class="fas fa-exclamation-circle me-1"></i>{{ $message }}
                            </div>
                        @enderror
                    </div>

                    <!-- Total Amount -->
                    <div class="col-md-6">
                        <label for="total_amount" class="form-label fw-semibold">
                            {{-- <i class="fas fa-dollar-sign me-2 text-danger"></i> --}}
                            Total Amount *
                        </label>
                        <div class="input-group input-group-lg">
                            <span class="input-group-text"><strong>৳</strong></span>
                            <input type="number" 
                                   step="0.01" 
                                   min="0" 
                                   class="form-control @error('total_amount') is-invalid @enderror" 
                                   id="total_amount" 
                                   name="total_amount" 
                                   value="{{ old('total_amount', $influencerRate->total_amount) }}" 
                                   placeholder="0.00"
                                   required>
                            @error('total_amount')
                                <div class="invalid-feedback">
                                    <i class="fas fa-exclamation-circle me-1"></i>{{ $message }}
                                </div>
                            @enderror
                        </div>
                        <div class="form-text">
                            <i class="fas fa-info-circle me-1"></i>
                            Current amount: <strong>৳</strong>{{ number_format($influencerRate->total_amount, 2) }}
                        </div>
                    </div>

                    <!-- Content Overview -->
                    <div class="col-12">
                        <label for="content_overview" class="form-label fw-semibold">
                            <i class="fas fa-file-alt me-2 text-secondary"></i>
                            Content Overview *
                        </label>
                        <textarea class="form-control @error('content_overview') is-invalid @enderror" 
                                  id="content_overview" 
                                  name="content_overview" 
                                  rows="5" 
                                  placeholder="Describe the content deliverables, posting schedule, platform specifications, and any special requirements..."
                                  required>{{ old('content_overview', $influencerRate->content_overview) }}</textarea>
                        @error('content_overview')
                            <div class="invalid-feedback">
                                <i class="fas fa-exclamation-circle me-1"></i>{{ $message }}
                            </div>
                        @enderror
                        <div class="form-text">
                            <i class="fas fa-lightbulb me-1"></i>
                            Include details about content type, platforms, deliverables, timeline, and any specific requirements
                        </div>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="d-flex gap-3 mt-5 pt-4 border-top">
                    <button type="submit" class="action-btn" id="submitBtn">
                        Update Rate
                    </button>
                    <a href="{{ route('influencer-rates.show', $influencerRate) }}" class="btn btn-outline-secondary btn-lg">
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
                        <p class="card-text small text-muted mb-0">Changes will affect financial tracking and reporting across the campaign.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card border-danger">
                    <div class="card-body text-center p-4">
                        <i class="fas fa-trash fa-2x text-danger mb-3"></i>
                        <h6 class="card-title">Delete Rate</h6>
                        <button class="btn btn-sm btn-outline-danger" onclick="confirmDelete()">
                            Delete This Rate
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Rate Comparison -->
        <div class="bg-white rounded-3 shadow-sm p-4 mt-4">
            <h6 class="mb-3">
                <i class="fas fa-chart-line text-success me-2"></i>
                Rate Comparison & Analytics
            </h6>
            
            <div class="row text-center">
                <div class="col-md-3">
                    <div class="border-end">
                        <div class="fw-bold text-primary"><strong>৳</strong>{{ number_format($influencerRate->total_amount, 2) }}</div>
                        <small class="text-muted">Current Rate</small>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="border-end">
                        <div class="fw-bold text-success"><strong>৳</strong>{{ number_format($influencerRate->influencer->influencerRates->avg('total_amount'), 2) }}</div>
                        <small class="text-muted">Influencer Avg</small>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="border-end">
                        <div class="fw-bold text-warning"><strong>৳</strong>{{ number_format($influencerRate->campaign->influencerRates->avg('total_amount'), 2) }}</div>
                        <small class="text-muted">Campaign Avg</small>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="fw-bold text-info"><strong>৳</strong>{{ number_format($influencerRate->brand->influencerRates->avg('total_amount'), 2) }}</div>
                    <small class="text-muted">Brand Avg</small>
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
                    Confirm Rate Deletion
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="text-center mb-4">
                    <div class="user-avatar mx-auto mb-3" style="width: 60px; height: 60px; background: linear-gradient(135deg, #ef4444, #dc2626);">
                        <i class="fas fa-trash fa-lg text-white"></i>
                    </div>
                    <h6>Delete this influencer rate?</h6>
                    <p class="text-muted">This action cannot be undone and will:</p>
                </div>
                
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        <li>Remove the <strong>৳</strong>{{ number_format($influencerRate->total_amount, 2) }} rate from campaign budget</li>
                        <li>Delete partnership record between {{ $influencerRate->influencer->name }} and {{ $influencerRate->campaign->name }}</li>
                        <li>Affect campaign and influencer performance analytics</li>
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
                <form action="{{ route('influencer-rates.destroy', $influencerRate) }}" method="POST" class="d-inline">
                    @csrf @method('DELETE')
                    <button type="submit" class="btn btn-danger" id="deleteBtn" disabled>
                        <i class="fas fa-trash me-2"></i>Delete Rate
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
$(document).ready(function() {
    const form = $('#editRateForm');
    const submitBtn = $('#submitBtn');
    const amountInput = $('#total_amount');
    const originalAmount = {{ $influencerRate->total_amount }};

    // Track changes
    let hasChanges = false;
    const originalValues = {};
    
    // Store original values
    form.find('input, select, textarea').each(function() {
        originalValues[$(this).attr('name')] = $(this).val();
    });

    // Detect changes
    form.find('input, select, textarea').on('change input', function() {
        checkForChanges();
        if ($(this).attr('name') === 'total_amount') {
            highlightAmountChange();
        }
    });

    function checkForChanges() {
        hasChanges = false;
        form.find('input, select, textarea').each(function() {
            if ($(this).val() !== originalValues[$(this).attr('name')]) {
                hasChanges = true;
                return false;
            }
        });
        
        submitBtn.prop('disabled', !hasChanges);
        if (hasChanges) {
            submitBtn.removeClass('btn-secondary').addClass('action-btn');
        } else {
            submitBtn.removeClass('action-btn').addClass('btn-secondary');
        }
    }

    function highlightAmountChange() {
        const newAmount = parseFloat(amountInput.val()) || 0;
        const difference = newAmount - originalAmount;
        
        if (difference !== 0) {
            amountInput.css('border-color', difference > 0 ? '#10b981' : '#ef4444');
            amountInput.css('box-shadow', `0 0 0 0.2rem rgba(${difference > 0 ? '16, 185, 129' : '239, 68, 68'}, 0.25)`);
        } else {
            amountInput.css('border-color', '');
            amountInput.css('box-shadow', '');
        }
    }

    // Amount formatting
    amountInput.on('blur', function() {
        const value = parseFloat($(this).val());
        if (!isNaN(value)) {
            $(this).val(value.toFixed(2));
        }
    });

    // Form submission
    form.on('submit', function(e) {
        if (!hasChanges) {
            e.preventDefault();
            return;
        }
        
        submitBtn.html('<i class="fas fa-spinner fa-spin me-2"></i>Updating Rate...');
        submitBtn.prop('disabled', true);
    });

    // Delete confirmation
    const confirmCheckbox = $('#confirmDelete');
    const deleteBtn = $('#deleteBtn');
    
    confirmCheckbox.on('change', function() {
        deleteBtn.prop('disabled', !this.checked);
    });

    // Initial check
    checkForChanges();

    // Character counter for content overview
    const contentTextarea = $('#content_overview');
    const maxLength = 1000;
    
    contentTextarea.after(`<div class="form-text text-end" id="charCounter">${contentTextarea.val().length} / ${maxLength} characters</div>`);
    
    contentTextarea.on('input', function() {
        const length = $(this).val().length;
        $('#charCounter').text(`${length} / ${maxLength} characters`);
        
        if (length > maxLength * 0.9) {
            $('#charCounter').addClass('text-warning');
        } else {
            $('#charCounter').removeClass('text-warning');
        }
    });

    // Warn about unsaved changes
    window.addEventListener('beforeunload', function(e) {
        if (hasChanges) {
            e.preventDefault();
            e.returnValue = '';
        }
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
.form-control:focus, .form-select:focus {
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

.action-btn {
    background: linear-gradient(135deg, #f59e0b, #d97706);
    color: white;
    border: none;
    padding: 0.75rem 1.5rem;
    border-radius: 0.75rem;
    font-weight: 500;
    transition: all 0.3s ease;
}

.action-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 15px rgba(245, 158, 11, 0.4);
    color: white;
}

.btn-secondary {
    background: #6b7280;
    border-color: #6b7280;
}
</style>
@endpush