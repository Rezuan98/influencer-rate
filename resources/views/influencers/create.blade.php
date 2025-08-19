{{-- File: resources/views/influencers/create.blade.php --}}
@extends('home.home')

@section('title', 'Add New Influencer - Influence Hub')
@section('page-title', 'Add New Influencer')

@section('content')
<div class="row justify-content-center">
    <div class="col-xl-8">
        <!-- Header Section -->
        <div class="text-center mb-4">
            <div class="user-avatar mx-auto mb-3" style="width: 80px; height: 80px; background: linear-gradient(135deg, #f59e0b, #d97706); font-size: 2rem;">
                <i class="fas fa-user-plus"></i>
            </div>
            <h3 class="mb-2">Add New Influencer</h3>
            <p class="text-muted">Expand your network by adding a new influencer to your platform</p>
        </div>

        <div class="bg-white rounded-3 shadow-sm p-5">
            <form action="{{ route('influencers.store') }}" method="POST" id="influencerForm">
                @csrf
                
                <div class="row g-4">
                    <!-- Influencer Name -->
                    <div class="col-12">
                        <label for="name" class="form-label fw-semibold">
                            <i class="fas fa-user me-2 text-warning" style="color: #f59e0b;"></i>
                            Influencer Name *
                        </label>
                        <input type="text" 
                               class="form-control form-control-lg @error('name') is-invalid @enderror" 
                               id="name" 
                               name="name" 
                               value="{{ old('name') }}" 
                               placeholder="Enter influencer name (e.g., Sarah Johnson)"
                               required>
                        @error('name')
                            <div class="invalid-feedback">
                                <i class="fas fa-exclamation-circle me-1"></i>{{ $message }}
                            </div>
                        @enderror
                        <div class="form-text">
                            <i class="fas fa-info-circle me-1"></i>
                            This name will be used to identify the influencer across all campaigns
                        </div>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="d-flex gap-3 mt-5 pt-4 border-top">
                    <button type="submit" class="action-btn" id="submitBtn" style="background: linear-gradient(135deg, #f59e0b, #d97706);">
                        <i class="fas fa-save me-2"></i>Create Influencer
                    </button>
                    <a href="{{ route('influencers.index') }}" class="btn btn-outline-secondary btn-lg">
                        <i class="fas fa-arrow-left me-2"></i>Back to Influencers
                    </a>
                </div>
            </form>
        </div>

        <!-- Information Card -->
        <div class="mt-4">
            <div class="card border-0" style="background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%); color: white;">
                <div class="card-body p-4">
                    <h5 class="card-title mb-3">
                        <i class="fas fa-lightbulb me-2"></i>
                        Next Steps After Creating
                    </h5>
                    <div class="row g-3">
                        <div class="col-md-4">
                            <div class="d-flex align-items-center">
                                <div class="rounded-circle bg-white bg-opacity-20 p-2 me-3">
                                    <i class="fas fa-bullhorn"></i>
                                </div>
                                <div>
                                    <h6 class="mb-1">Create Campaigns</h6>
                                    <small>Set up influencer campaigns</small>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="d-flex align-items-center">
                                <div class="rounded-circle bg-white bg-opacity-20 p-2 me-3">
                                    <i class="fas fa-dollar-sign"></i>
                                </div>
                                <div>
                                    <h6 class="mb-1">Set Rates</h6>
                                    <small>Define content pricing</small>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="d-flex align-items-center">
                                <div class="rounded-circle bg-white bg-opacity-20 p-2 me-3">
                                    <i class="fas fa-chart-line"></i>
                                </div>
                                <div>
                                    <h6 class="mb-1">Track Performance</h6>
                                    <small>Monitor campaign results</small>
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
        border-color: #f59e0b;
        box-shadow: 0 0 0 0.2rem rgba(245, 158, 11, 0.25);
    }

    .form-control-lg {
        padding: 0.875rem 1.25rem;
        font-size: 1.1rem;
    }

    .text-warning {
        color: #f59e0b !important;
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
        box-shadow: 0 4px 15px rgba(245, 158, 11, 0.4);
    }
</style>
@endpush

@push('scripts')
<script>
$(document).ready(function() {
    // Form validation and enhancement
    const form = $('#influencerForm');
    const nameInput = $('#name');
    const submitBtn = $('#submitBtn');

    // Real-time validation
    nameInput.on('input', function() {
        const value = $(this).val().trim();
        if (value.length < 2) {
            $(this).addClass('is-invalid');
            submitBtn.prop('disabled', true);
        } else {
            $(this).removeClass('is-invalid').addClass('is-valid');
            submitBtn.prop('disabled', false);
        }
    });

    // Form submission with loading state
    form.on('submit', function(e) {
        submitBtn.html('<i class="fas fa-spinner fa-spin me-2"></i>Creating Influencer...');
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