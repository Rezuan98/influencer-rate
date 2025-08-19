{{-- File: resources/views/brands/create.blade.php --}}
@extends('home.home')

@section('title', 'Add New Brand - Influence Hub')
@section('page-title', 'Add New Brand')

@section('content')
<div class="row justify-content-center">
    <div class="col-xl-8">
        <!-- Header Section -->
        <div class="text-center mb-4">
            <div class="user-avatar mx-auto mb-3" style="width: 80px; height: 80px; background: linear-gradient(135deg, #10b981, #059669); font-size: 2rem;">
                <i class="fas fa-tags"></i>
            </div>
            <h3 class="mb-2">Add New Brand</h3>
            <p class="text-muted">Expand your portfolio by adding a new brand to manage</p>
        </div>

        <div class="bg-white rounded-3 shadow-sm p-5">
            <form action="{{ route('brands.store') }}" method="POST" id="brandForm">
                @csrf
                
                <div class="row g-4">
                    <!-- Brand Name -->
                    <div class="col-12">
                        <label for="name" class="form-label fw-semibold">
                            <i class="fas fa-tag me-2 text-success"></i>
                            Brand Name *
                        </label>
                        <input type="text" 
                               class="form-control form-control-lg @error('name') is-invalid @enderror" 
                               id="name" 
                               name="name" 
                               value="{{ old('name') }}" 
                               placeholder="Enter brand name (e.g., Nike, Coca-Cola, Apple)"
                               required>
                        @error('name')
                            <div class="invalid-feedback">
                                <i class="fas fa-exclamation-circle me-1"></i>{{ $message }}
                            </div>
                        @enderror
                        <div class="form-text">
                            <i class="fas fa-info-circle me-1"></i>
                            This name will be used to identify the brand across all campaigns
                        </div>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="d-flex gap-3 mt-5 pt-4 border-top">
                    <button type="submit" class="action-btn" id="submitBtn">
                        <i class="fas fa-save me-2"></i>Create Brand
                    </button>
                    <a href="{{ route('brands.index') }}" class="btn btn-outline-secondary btn-lg">
                        <i class="fas fa-arrow-left me-2"></i>Back to Brands
                    </a>
                </div>
            </form>
        </div>

        <!-- Information Card -->
        <div class="mt-4">
            <div class="card border-0" style="background: linear-gradient(135deg, #10b981 0%, #059669 100%); color: white;">
                <div class="card-body p-4">
                    <h5 class="card-title mb-3">
                        <i class="fas fa-lightbulb me-2"></i>
                        Next Steps After Creating
                    </h5>
                    <div class="row g-3">
                        <div class="col-md-4">
                            <div class="d-flex align-items-center">
                                <div class="rounded-circle bg-white bg-opacity-20 p-2 me-3">
                                    <i class="fas fa-building"></i>
                                </div>
                                <div>
                                    <h6 class="mb-1">Connect Business Units</h6>
                                    <small>Link brand with business units</small>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="d-flex align-items-center">
                                <div class="rounded-circle bg-white bg-opacity-20 p-2 me-3">
                                    <i class="fas fa-handshake"></i>
                                </div>
                                <div>
                                    <h6 class="mb-1">Partner with Agencies</h6>
                                    <small>Set up agency partnerships</small>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="d-flex align-items-center">
                                <div class="rounded-circle bg-white bg-opacity-20 p-2 me-3">
                                    <i class="fas fa-bullhorn"></i>
                                </div>
                                <div>
                                    <h6 class="mb-1">Launch Campaigns</h6>
                                    <small>Start influencer marketing</small>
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
        border-color: #10b981;
        box-shadow: 0 0 0 0.2rem rgba(16, 185, 129, 0.25);
    }

    .form-control-lg {
        padding: 0.875rem 1.25rem;
        font-size: 1.1rem;
    }

    .text-success {
        color: #10b981 !important;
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
        box-shadow: 0 4px 15px rgba(16, 185, 129, 0.4);
    }
</style>
@endpush

@push('scripts')
<script>
$(document).ready(function() {
    // Form validation and enhancement
    const form = $('#brandForm');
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
        submitBtn.html('<i class="fas fa-spinner fa-spin me-2"></i>Creating Brand...');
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