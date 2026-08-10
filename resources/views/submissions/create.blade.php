{{-- File: resources/views/submissions/create.blade.php --}}
@extends('home.home')

@section('title', ($rate ? 'Edit' : 'Submit').' Campaign Data - Influence Hub')
@section('page-title', $rate ? 'Edit Campaign Data' : 'Submit Campaign Data')

@php
    // Rows come from old input (validation bounce), then the record being edited, then one blank row.
    $deliverableRows = old('deliverables')
        ?? ($rate?->deliverables->map(fn ($d) => [
                'id' => $d->id,
                'title' => $d->title,
                'type' => $d->type,
                'platform' => $d->platform,
                'status' => $d->status,
                'due_date' => $d->due_date?->format('Y-m-d'),
                'published_at' => $d->published_at?->format('Y-m-d'),
                'content_url' => $d->content_url,
                'views' => $d->views,
                'reach' => $d->reach,
                'likes' => $d->likes,
                'comments' => $d->comments,
                'shares' => $d->shares,
                'notes' => $d->notes,
            ])->all())
        ?? [[]];

    $socialRows = old('social_accounts')
        ?? ($rate?->influencer?->socialAccounts->map(fn ($a) => [
                'platform' => $a->platform,
                'handle' => $a->handle,
                'url' => $a->url,
                'followers' => $a->followers,
                'engagement_rate' => $a->engagement_rate,
            ])->all())
        ?? [];

    $value = fn ($field, $fallback = null) => old($field, $fallback);
@endphp

@section('content')
<div class="row justify-content-center">
    <div class="col-xxl-11">

        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h3 class="mb-1">{{ $rate ? 'Edit Campaign Data' : 'Submit Campaign Data' }}</h3>
                <p class="text-muted mb-0">
                    Everything the dashboard shows for an engagement — budget, content pieces and their performance — in one form.
                </p>
            </div>
            <a href="{{ route('imports.index') }}" class="btn btn-outline-primary">
                <i class="fas fa-file-import me-2"></i>Upload Excel / CSV instead
            </a>
        </div>

        <form action="{{ $rate ? route('submissions.update', $rate) : route('submissions.store') }}" method="POST" id="submissionForm">
            @csrf
            @if($rate)
                @method('PUT')
            @endif

            {{-- 1. Engagement --}}
            <div class="bg-white rounded-3 shadow-sm p-4 p-lg-5 mb-4">
                <h5 class="mb-4"><i class="fas fa-layer-group me-2 text-primary"></i>Engagement</h5>

                <div class="row g-4">
                    <div class="col-md-4">
                        <label for="business_unit" class="form-label fw-semibold">Business Unit *</label>
                        <input type="text" class="form-control form-control-lg @error('business_unit') is-invalid @enderror"
                               id="business_unit" name="business_unit" list="business-unit-options" required
                               value="{{ $value('business_unit', $rate?->businessUnit?->name ?? '') }}"
                               placeholder="e.g. BnW">
                        <datalist id="business-unit-options">
                            @foreach($businessUnits as $name)<option value="{{ $name }}"></option>@endforeach
                        </datalist>
                        <div class="form-text">Pick an existing one or type a new name.</div>
                        @error('business_unit')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-md-4">
                        <label for="brand" class="form-label fw-semibold">Brand *</label>
                        <input type="text" class="form-control form-control-lg @error('brand') is-invalid @enderror"
                               id="brand" name="brand" list="brand-options" required
                               value="{{ $value('brand', $rate?->brand?->name ?? ($prefill['brand'] ?? '')) }}"
                               placeholder="e.g. Vaseline">
                        <datalist id="brand-options">
                            @foreach($brands as $name)<option value="{{ $name }}"></option>@endforeach
                        </datalist>
                        @error('brand')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-md-4">
                        <label for="agency" class="form-label fw-semibold">Agency *</label>
                        @if($lockedAgency)
                            <input type="text" class="form-control form-control-lg" value="{{ $lockedAgency }}" disabled>
                            <input type="hidden" name="agency" value="{{ $lockedAgency }}">
                            <div class="form-text"><i class="fas fa-lock me-1"></i>Your account submits for {{ $lockedAgency }}.</div>
                        @else
                            <input type="text" class="form-control form-control-lg @error('agency') is-invalid @enderror"
                                   id="agency" name="agency" list="agency-options" required
                                   value="{{ $value('agency', $rate?->agency?->name ?? '') }}"
                                   placeholder="e.g. Stackmist">
                            <datalist id="agency-options">
                                @foreach($agencies as $name)<option value="{{ $name }}"></option>@endforeach
                            </datalist>
                        @endif
                        @error('agency')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-md-4">
                        <label for="campaign" class="form-label fw-semibold">Campaign *</label>
                        <input type="text" class="form-control form-control-lg @error('campaign') is-invalid @enderror"
                               id="campaign" name="campaign" list="campaign-options" required
                               value="{{ $value('campaign', $rate?->campaign?->name ?? ($prefill['campaign'] ?? '')) }}"
                               placeholder="e.g. Gluta Hya IM">
                        <datalist id="campaign-options">
                            @foreach($campaigns as $name)<option value="{{ $name }}"></option>@endforeach
                        </datalist>
                        @error('campaign')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-md-4">
                        <label for="influencer" class="form-label fw-semibold">Influencer *</label>
                        <input type="text" class="form-control form-control-lg @error('influencer') is-invalid @enderror"
                               id="influencer" name="influencer" list="influencer-options" required
                               value="{{ $value('influencer', $rate?->influencer?->name ?? ($prefill['influencer'] ?? '')) }}"
                               placeholder="e.g. Protity">
                        <datalist id="influencer-options">
                            @foreach($influencers as $name)<option value="{{ $name }}"></option>@endforeach
                        </datalist>
                        @error('influencer')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-md-4">
                        <label for="total_amount" class="form-label fw-semibold">Total Rate (BDT) *</label>
                        <div class="input-group input-group-lg">
                            <span class="input-group-text">৳</span>
                            <input type="number" step="0.01" min="0"
                                   class="form-control @error('total_amount') is-invalid @enderror"
                                   id="total_amount" name="total_amount" required
                                   value="{{ $value('total_amount', $rate?->total_amount) }}" placeholder="0.00">
                            @error('total_amount')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>

                    <div class="col-12">
                        <label for="content_overview" class="form-label fw-semibold">Content Overview *</label>
                        <textarea class="form-control @error('content_overview') is-invalid @enderror"
                                  id="content_overview" name="content_overview" rows="3" required
                                  placeholder="e.g. 1 Event Reel&#10;1 Product Review Content">{{ $value('content_overview', $rate?->content_overview) }}</textarea>
                        @error('content_overview')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>
            </div>

            {{-- 2. Content pieces --}}
            <div class="bg-white rounded-3 shadow-sm p-4 p-lg-5 mb-4">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div>
                        <h5 class="mb-1"><i class="fas fa-photo-film me-2 text-success"></i>Content Pieces &amp; Performance</h5>
                        <p class="text-muted small mb-0">One row per post per platform. Metrics can be left blank and filled in later.</p>
                    </div>
                    <button type="button" class="btn btn-success" data-add-row="deliverables">
                        <i class="fas fa-plus me-2"></i>Add content
                    </button>
                </div>

                <div id="deliverables-rows">
                    @foreach($deliverableRows as $index => $row)
                        @include('submissions.partials.deliverable-row', ['index' => $index, 'row' => $row, 'platforms' => $platforms, 'statuses' => $statuses])
                    @endforeach
                </div>

                <p class="text-muted small mb-0 mt-2">
                    Removing a row here deletes that content piece from the dashboard when you save.
                </p>
            </div>

            {{-- 3. Social accounts --}}
            <div class="bg-white rounded-3 shadow-sm p-4 p-lg-5 mb-4">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div>
                        <h5 class="mb-1"><i class="fas fa-hashtag me-2 text-info"></i>Influencer Social Accounts</h5>
                        <p class="text-muted small mb-0">Optional. Shown on the influencer's profile — handle, audience size and engagement rate.</p>
                    </div>
                    <button type="button" class="btn btn-outline-info" data-add-row="social_accounts">
                        <i class="fas fa-plus me-2"></i>Add account
                    </button>
                </div>

                <div id="social_accounts-rows">
                    @foreach($socialRows as $index => $row)
                        @include('submissions.partials.social-row', ['index' => $index, 'row' => $row, 'platforms' => $platforms])
                    @endforeach
                </div>
            </div>

            <div class="d-flex justify-content-between align-items-center mb-5">
                <a href="{{ $rate ? route('influencer-rates.show', $rate) : route('influencer-rates.index') }}" class="btn btn-light btn-lg">
                    <i class="fas fa-arrow-left me-2"></i>Cancel
                </a>
                <button type="submit" class="btn btn-primary btn-lg px-4">
                    <i class="fas fa-save me-2"></i>{{ $rate ? 'Save changes' : 'Submit data' }}
                </button>
            </div>
        </form>
    </div>
</div>

{{-- Row templates for the "Add" buttons --}}
<template id="deliverables-template">
    @include('submissions.partials.deliverable-row', ['index' => '__INDEX__', 'row' => [], 'platforms' => $platforms, 'statuses' => $statuses])
</template>

<template id="social_accounts-template">
    @include('submissions.partials.social-row', ['index' => '__INDEX__', 'row' => [], 'platforms' => $platforms])
</template>
@endsection

@push('scripts')
<script>
    (function () {
        const counters = {
            deliverables: {{ count($deliverableRows) }},
            social_accounts: {{ count($socialRows) }},
        };

        document.querySelectorAll('[data-add-row]').forEach(function (button) {
            button.addEventListener('click', function () {
                const group = button.dataset.addRow;
                const template = document.getElementById(group + '-template').innerHTML;

                document.getElementById(group + '-rows')
                    .insertAdjacentHTML('beforeend', template.replaceAll('__INDEX__', counters[group]++));
            });
        });

        document.addEventListener('click', function (event) {
            const remove = event.target.closest('[data-remove-row]');

            if (remove) {
                remove.closest('[data-row]').remove();
            }
        });
    })();
</script>
@endpush
