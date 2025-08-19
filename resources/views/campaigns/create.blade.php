{{-- File: resources/views/campaigns/create.blade.php --}}
@extends('home.home')

@section('title', 'Create New Campaign - Influence Hub')
@section('page-title', 'Create New Campaign')

@section('content')
<div class="row justify-content-center">
    <div class="col-xl-8">
        <!-- Header Section -->
        <div class="text-center mb-4">
            <div class="user-avatar mx-auto mb-3" style="width: 80px; height: 80px; background: linear-gradient(135deg, #6366f1, #8b5cf6); font-size: 2rem;">
                <i class="fas fa-bullhorn"></i>
            </div>
            <h3 class="mb-2">Create New Campaign</h3>
            <p class="text-muted">Launch a new influencer marketing campaign to reach your target audience</p>
        </div>

        <div class="bg-white rounded-3 shadow-sm p-5">
            <form action="{{ route('campaigns.store') }}" method="POST" id="campaignForm">
                @csrf
                
                <div class="row g-4">
                    <!-- Campaign Name -->
                    <div class="col-12">
                        <label for="name" class="form-label fw-semibold">
                            <i class="fas fa-bullhorn me-2 text-primary" style="color: #6366f1;"></i>
                            Campaign Name *
                        </label>
                        <input type="text" 
                               class="form-control form-control-lg @error('name') is-invalid @enderror" 
                               id="name" 
                               name="name" 
                               value="{{ old('name') }}" 
                               placeholder="Enter campaign name (e.g., Summer Product Launch 2025)"
                               required>
                        @error('name')
                            <div class="invalid-feedback">
                                <i class="fas fa-exclamation-circle me-1"></i>{{ $message }}
                            </div>
                        @enderror
                        <div class="form-text">
                            <i class="fas fa-info-circle me-1"></i>
                            Choose a descriptive name that clearly identifies this campaign
                        </div>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="d-flex gap-3 mt-5 pt-4 border-top">
                    <button type="submit" class="action-btn" id="submitBtn">
                        <i class="fas fa-save me-2"></i>Create Campaign
                    </button>
                    <a href="{{ route('campaigns.index') }}" class="btn btn-outline-secondary btn-lg">
                        <i class="fas fa-arrow-left me-2"></i>Back to Campaigns
                    </a>
                </div>
            </form>
        </div>

        <!-- Information Card -->
        <div class="mt-4">
            <div class="card border-0" style="background: linear-gradient(135deg, #6366f1 0%, #8b5cf6 100%); color: white;">
                <div class="card-body p-4">
                    <h5 class="card-title mb-3">
                        <i class="fas fa-lightbulb me-2"></i>
                        Next Steps After Creating
                    </h5>
                    <div class="row g-3">
                        <div class="col-md-4">
                            <div class="d-flex align-items-center">
                                <div class="rounded-circle bg-white bg-opacity-20 p-2 me-3">
                                    <i class="fas fa-users"></i>
                                </div>
                                <div>
                                    <h6 class="mb-1">Add Influencers</h6>
                                    <small>Set up influencer partnerships</small>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="d-flex align-items-center">
                                <div class="rounded-circle bg-white bg-opacity-20 p-2 me-3">
                                    <i class="fas fa-dollar-sign"></i>
                                </div>
                                <div>
                                    <h6 class="mb-1">Define Rates</h6>
                                    <small>Set content pricing & deliverables</small>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="d-flex align-items-center">
                                <div class="rounded-circle bg-white bg-opacity-20 p-2 me-3">
                                    <i class="fas fa-chart-line"></i>
                                </div>
                                <div>
                                    <h6 class="mb-1">Track Progress</h6>
                                    <small>Monitor campaign performance</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
    .form-control:focus {
        border-color: #6366f1;
        box-shadow: 0 0 0 0.2rem rgba(99, 102, 241, 0.25);
    }

    .form-control-lg {
        padding: 0.875rem 1.25rem;
        font-size: 1.1rem;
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
        box-shadow: 0 4px 15px rgba(99, 102, 241, 0.4);
    }

    .form-text {
        color: #6b7280;
        font-size: 0.875rem;
    }
</style>
@endpush

@push('scripts')
<script>
$(document).ready(function() {
    // Form validation and enhancement
    const form = $('#campaignForm');
    const nameInput = $('#name');
    const submitBtn = $('#submitBtn');

    // Real-time validation
    nameInput.on('input', function() {
        const value = $(this).val().trim();
        if (value.length < 3) {
            $(this).addClass('is-invalid');
            submitBtn.prop('disabled', true);
        } else {
            $(this).removeClass('is-invalid').addClass('is-valid');
            submitBtn.prop('disabled', false);
        }
    });

    // Form submission with loading state
    form.on('submit', function(e) {
        submitBtn.html('<i class="fas fa-spinner fa-spin me-2"></i>Creating Campaign...');
        submitBtn.prop('disabled', true);
    });

    // Auto-focus on name input
    nameInput.focus();

    // Add entrance animation
    $('.bg-white').css({
        'opacity': '0',
        'transform': 'translateY(30px)'
    }).animate({
        'opacity': '1'
    }, 600).css('transform', 'translateY(0)');
});
</script>
@endpush