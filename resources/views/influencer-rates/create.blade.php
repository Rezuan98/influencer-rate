{{-- File: resources/views/influencer-rates/create.blade.php --}}
@extends('home.home')

@section('title', 'Add New Influencer Rate - Influence Hub')
@section('page-title', 'Add New Influencer Rate')

@section('content')
<div class="row justify-content-center">
    <div class="col-xl-10">
        <!-- Header Section -->
        <div class="text-center mb-4">
            <div class="user-avatar mx-auto mb-3" style="width: 80px; height: 80px; background: linear-gradient(135deg, #06b6d4, #0891b2); font-size: 2rem;">
                <i class="fas fa-dollar-sign"></i>
            </div>
            <h3 class="mb-2">Add New Influencer Rate</h3>
            <p class="text-muted">Set up pricing for influencer campaigns and content collaborations</p>
        </div>

        <div class="bg-white rounded-3 shadow-sm p-5">
            <form action="{{ route('influencer-rates.store') }}" method="POST" id="influencerRateForm">
                @csrf
                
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
                                <option value="{{ $businessUnit->id }}" {{ old('business_unit_id') == $businessUnit->id ? 'selected' : '' }}>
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
                                <option value="{{ $brand->id }}" {{ old('brand_id') == $brand->id ? 'selected' : '' }}>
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
                                <option value="{{ $agency->id }}" {{ old('agency_id') == $agency->id ? 'selected' : '' }}>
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
                                <option value="{{ $influencer->id }}" {{ old('influencer_id') == $influencer->id ? 'selected' : '' }}>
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
                                <option value="{{ $campaign->id }}" {{ old('campaign_id') == $campaign->id ? 'selected' : '' }}>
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
                                   value="{{ old('total_amount') }}" 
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
                            Enter the total amount to be paid to the influencer for this campaign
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
                                  rows="4" 
                                  placeholder="Describe the content deliverables, posting schedule, platform specifications, and any special requirements..."
                                  required>{{ old('content_overview') }}</textarea>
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
                        <i class="fas fa-save me-2"></i>Create Influencer Rate
                    </button>
                    <a href="{{ route('influencer-rates.index') }}" class="btn btn-outline-secondary btn-lg">
                        <i class="fas fa-arrow-left me-2"></i>Back to Rates
                    </a>
                </div>
            </form>
        </div>

        <!-- Information Cards -->
        <div class="row g-4 mt-4">
            <div class="col-md-6">
                <div class="card border-0" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white;">
                    <div class="card-body p-4">
                        <h5 class="card-title mb-3">
                            <i class="fas fa-lightbulb me-2"></i>
                            Rate Setting Tips
                        </h5>
                        <ul class="mb-0">
                            <li>Consider influencer's follower count and engagement</li>
                            <li>Factor in content complexity and production time</li>
                            <li>Include usage rights and exclusivity terms</li>
                            <li>Account for platform-specific requirements</li>
                        </ul>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card border-0" style="background: linear-gradient(135deg, #10b981 0%, #059669 100%); color: white;">
                    <div class="card-body p-4">
                        <h5 class="card-title mb-3">
                            <i class="fas fa-check-circle me-2"></i>
                            Content Overview Guide
                        </h5>
                        <ul class="mb-0">
                            <li>Specify number of posts/stories/videos</li>
                            <li>Define posting schedule and timing</li>
                            <li>Include hashtag and mention requirements</li>
                            <li>Note any approval processes needed</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
    .form-control:focus, .form-select:focus {
        border-color: #06b6d4;
        box-shadow: 0 0 0 0.2rem rgba(6, 182, 212, 0.25);
    }

    .form-control-lg, .form-select-lg {
        padding: 0.875rem 1.25rem;
        font-size: 1.1rem;
    }

    .input-group-text {
        font-weight: 600;
        background: #f8fafc;
        border-color: #e2e8f0;
    }

    .card {
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .card:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(0,0,0,0.15);
    }

    #submitBtn:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 15px rgba(6, 182, 212, 0.4);
    }

    .form-select option {
        padding: 0.5rem;
    }
</style>
@endpush

@push('scripts')
<script>
$(document).ready(function() {
    const form = $('#influencerRateForm');
    const submitBtn = $('#submitBtn');
    const amountInput = $('#total_amount');

    // Form validation
    function validateForm() {
        const requiredFields = form.find('[required]');
        let isValid = true;

        requiredFields.each(function() {
            if (!$(this).val()) {
                isValid = false;
                return false;
            }
        });

        submitBtn.prop('disabled', !isValid);
        return isValid;
    }

    // Real-time validation
    form.find('[required]').on('change input', validateForm);

    // Amount formatting
    amountInput.on('blur', function() {
        const value = parseFloat($(this).val());
        if (!isNaN(value)) {
            $(this).val(value.toFixed(2));
        }
    });

    // Form submission with loading state
    form.on('submit', function(e) {
        if (!validateForm()) {
            e.preventDefault();
            return;
        }
        
        submitBtn.html('<i class="fas fa-spinner fa-spin me-2"></i>Creating Rate...');
        submitBtn.prop('disabled', true);
    });

    // Initial validation
    validateForm();

    // Add entrance animation
    $('.bg-white').css({
        'opacity': '0',
        'transform': 'translateY(30px)'
    }).animate({
        'opacity': '1'
    }, 600).css('transform', 'translateY(0)');

    // Character counter for content overview
    const contentTextarea = $('#content_overview');
    const maxLength = 1000;
    
    contentTextarea.after(`<div class="form-text text-end" id="charCounter">0 / ${maxLength} characters</div>`);
    
    contentTextarea.on('input', function() {
        const length = $(this).val().length;
        $('#charCounter').text(`${length} / ${maxLength} characters`);
        
        if (length > maxLength * 0.9) {
            $('#charCounter').addClass('text-warning');
        } else {
            $('#charCounter').removeClass('text-warning');
        }
    });
});
</script>
@endpush