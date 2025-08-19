{{-- File: resources/views/agencies/create.blade.php --}}
@extends('home.home')

@section('title', 'Add New Agency - Influence Hub')
@section('page-title', 'Add New Agency')

@section('content')
<div class="row justify-content-center">
    <div class="col-xl-8">
        <!-- Header Section -->
        <div class="text-center mb-4">
            <div class="user-avatar mx-auto mb-3" style="width: 80px; height: 80px; background: linear-gradient(135deg, #8b5cf6, #a855f7); font-size: 2rem;">
                <i class="fas fa-handshake"></i>
            </div>
            <h3 class="mb-2">Add New Agency Partner</h3>
            <p class="text-muted">Expand your network by adding a new marketing agency partner</p>
        </div>

        <div class="bg-white rounded-3 shadow-sm p-5">
            <form action="{{ route('agencies.store') }}" method="POST" id="agencyForm">
                @csrf
                
                <div class="row g-4">
                    <!-- Agency Name -->
                    <div class="col-12">
                        <label for="name" class="form-label fw-semibold">
                            <i class="fas fa-building me-2 text-purple" style="color: #8b5cf6;"></i>
                            Agency Name *
                        </label>
                        <input type="text" 
                               class="form-control form-control-lg @error('name') is-invalid @enderror" 
                               id="name" 
                               name="name" 
                               value="{{ old('name') }}" 
                               placeholder="Enter agency name (e.g., Creative Marketing Solutions)"
                               required>
                        @error('name')
                            <div class="invalid-feedback">
                                <i class="fas fa-exclamation-circle me-1"></i>{{ $message }}
                            </div>
                        @enderror
                        <div class="form-text">
                            <i class="fas fa-info-circle me-1"></i>
                            This name will be used to identify the agency across the platform
                        </div>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="d-flex gap-3 mt-5 pt-4 border-top">
                    <button type="submit" class="action-btn" id="submitBtn">
                        <i class="fas fa-save me-2"></i>Create Agency
                    </button>
                    <a href="{{ route('agencies.index') }}" class="btn btn-outline-secondary btn-lg">
                        <i class="fas fa-arrow-left me-2"></i>Back to Agencies
                    </a>
                </div>
            </form>
        </div>

        <!-- Information Card -->
        <div class="mt-4">
            <div class="card border-0" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white;">
                <div class="card-body p-4">
                    <h5 class="card-title mb-3">
                        <i class="fas fa-lightbulb me-2"></i>
                        Next Steps After Creating
                    </h5>
                    <div class="row g-3">
                        <div class="col-md-4">
                            <div class="d-flex align-items-center">
                                <div class="rounded-circle bg-white bg-opacity-20 p-2 me-3">
                                    <i class="fas fa-tags"></i>
                                </div>
                                <div>
                                    <h6 class="mb-1">Connect Brands</h6>
                                    <small>Link agency with relevant brands</small>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="d-flex align-items-center">
                                <div class="rounded-circle bg-white bg-opacity-20 p-2 me-3">
                                    <i class="fas fa-users"></i>
                                </div>
                                <div>
                                    <h6 class="mb-1">Assign Influencers</h6>
                                    <small>Set up influencer campaigns</small>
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
        border-color: #8b5cf6;
        box-shadow: 0 0 0 0.2rem rgba(139, 92, 246, 0.25);
    }

    .form-control-lg {
        padding: 0.875rem 1.25rem;
        font-size: 1.1rem;
    }

    .text-purple {
        color: #8b5cf6 !important;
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
        box-shadow: 0 4px 15px rgba(139, 92, 246, 0.4);
    }
</style>
@endpush

@push('scripts')
<script>
$(document).ready(function() {
    // Form validation and enhancement
    const form = $('#agencyForm');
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
        submitBtn.html('<i class="fas fa-spinner fa-spin me-2"></i>Creating Agency...');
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