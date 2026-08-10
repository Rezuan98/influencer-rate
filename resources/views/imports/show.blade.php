{{-- File: resources/views/imports/show.blade.php --}}
@extends('home.home')

@section('title', 'Import preview - Influence Hub')
@section('page-title', $batch->status === 'committed' ? 'Import Report' : 'Import Preview')

@php
    $isSocial = $preview['type'] === \App\Models\ImportBatch::TYPE_SOCIAL_ACCOUNTS;
    $stats = $preview['stats'];
    $committed = $batch->status === 'committed';
@endphp

@section('content')
<div class="d-flex justify-content-between align-items-start mb-4 flex-wrap gap-3">
    <div>
        <h3 class="mb-1">{{ $batch->original_name }}</h3>
        <p class="text-muted mb-0">
            {{ $batch->typeLabel() }} · uploaded {{ $batch->created_at->diffForHumans() }}
            @if($committed)
                · <span class="badge bg-success">Imported {{ $batch->committed_at?->diffForHumans() }}</span>
            @endif
        </p>
    </div>
    <a href="{{ route('imports.index') }}" class="btn btn-light">
        <i class="fas fa-arrow-left me-2"></i>Back to imports
    </a>
</div>

@if($preview['missing_columns'])
    <div class="alert alert-danger">
        <strong><i class="fas fa-circle-exclamation me-2"></i>Missing required columns:</strong>
        {{ implode(', ', $preview['missing_columns']) }}.
        Download a template from the imports page and re-upload — nothing can be imported until these exist.
    </div>
@endif

<div class="row g-3 mb-4">
    <div class="col-6 col-lg-3">
        <div class="stat-card">
            <div class="stat-number">{{ number_format($preview['row_count']) }}</div>
            <div class="stat-label">Rows read</div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="stat-card {{ $preview['error_count'] ? 'danger' : 'success' }}">
            <div class="stat-number {{ $preview['error_count'] ? 'text-danger' : 'text-success' }}">
                {{ number_format($preview['error_count']) }}
            </div>
            <div class="stat-label">Rows with problems</div>
        </div>
    </div>

    @if($isSocial)
        <div class="col-6 col-lg-3">
            <div class="stat-card info">
                <div class="stat-number text-info">{{ number_format($stats['accounts']) }}</div>
                <div class="stat-label">Social accounts</div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="stat-card warning">
                <div class="stat-number text-warning">{{ number_format($stats['influencers']) }}</div>
                <div class="stat-label">Influencers touched</div>
            </div>
        </div>
    @else
        <div class="col-6 col-lg-3">
            <div class="stat-card info">
                <div class="stat-number text-info">{{ number_format($stats['engagements']) }}</div>
                <div class="stat-label">Engagements</div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="stat-card warning">
                <div class="stat-number text-warning">{{ number_format($stats['deliverables']) }}</div>
                <div class="stat-label">Content pieces</div>
            </div>
        </div>
    @endif
</div>

@unless($isSocial)
    <div class="bg-white rounded-3 shadow-sm p-4 mb-4">
        <h6 class="mb-3">What this file will create</h6>
        <div class="d-flex flex-wrap gap-2">
            <span class="badge bg-primary-subtle text-primary-emphasis p-2">{{ $stats['new_business_units'] }} new business units</span>
            <span class="badge bg-success-subtle text-success-emphasis p-2">{{ $stats['new_brands'] }} new brands</span>
            <span class="badge bg-secondary-subtle text-secondary-emphasis p-2">{{ $stats['new_agencies'] }} new agencies</span>
            <span class="badge bg-info-subtle text-info-emphasis p-2">{{ $stats['new_campaigns'] }} new campaigns</span>
            <span class="badge bg-warning-subtle text-warning-emphasis p-2">{{ $stats['new_influencers'] }} new influencers</span>
            <span class="badge bg-dark-subtle text-dark-emphasis p-2">{{ $stats['existing_engagements'] }} existing engagements updated</span>
        </div>
        @if($preview['unmapped_headers'])
            <p class="text-muted small mb-0 mt-3">
                <i class="fas fa-circle-info me-1"></i>Columns that will be ignored:
                <code>{{ implode(', ', $preview['unmapped_headers']) }}</code>
            </p>
        @endif
    </div>
@endunless

@if($preview['warning_count'])
    <div class="bg-white rounded-3 shadow-sm p-4 mb-4">
        <h6 class="text-warning-emphasis mb-3">
            <i class="fas fa-circle-exclamation me-2"></i>
            {{ $preview['warning_count'] }} row(s) import with adjustments
        </h6>
        <p class="text-muted small">These rows are kept — only the value named below is dropped.</p>
        <div class="table-responsive" style="max-height: 280px;">
            <table class="table table-sm">
                <thead class="sticky-top bg-white">
                    <tr><th style="width: 90px;">Row</th><th>Adjustment</th></tr>
                </thead>
                <tbody>
                    @foreach($preview['warnings'] as $warning)
                        <tr>
                            <td class="fw-semibold">{{ $warning['line'] }}</td>
                            <td class="small">{{ implode(' ', $warning['messages']) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endif

@if($preview['errors'])
    <div class="bg-white rounded-3 shadow-sm p-4 mb-4">
        <h6 class="text-danger mb-3">
            <i class="fas fa-triangle-exclamation me-2"></i>
            {{ $preview['error_count'] }} row(s) will be skipped
        </h6>
        <div class="table-responsive" style="max-height: 320px;">
            <table class="table table-sm">
                <thead class="sticky-top bg-white">
                    <tr><th style="width: 90px;">Row</th><th>Problem</th></tr>
                </thead>
                <tbody>
                    @foreach($preview['errors'] as $error)
                        <tr>
                            <td class="fw-semibold">{{ $error['line'] }}</td>
                            <td class="small">{{ implode(' ', $error['messages']) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <p class="text-muted small mb-0">Fix these rows in your file and upload again — valid rows can still be imported now.</p>
    </div>
@endif

<div class="bg-white rounded-3 shadow-sm p-4 mb-4">
    <h6 class="mb-3">Preview</h6>

    @if($isSocial)
        <div class="table-responsive">
            <table class="table table-sm align-middle">
                <thead>
                    <tr>
                        <th>Row</th><th>Influencer</th><th>Platform</th><th>Handle</th>
                        <th class="text-end">Followers</th><th class="text-end">ER %</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach(array_slice($preview['accounts'], 0, 50) as $account)
                        <tr>
                            <td class="text-muted">{{ $account['line'] }}</td>
                            <td class="fw-semibold">{{ $account['influencer'] }}</td>
                            <td>{{ ucfirst($account['platform']) }}</td>
                            <td>{{ $account['handle'] }}</td>
                            <td class="text-end">{{ $account['followers'] !== null ? number_format($account['followers']) : '—' }}</td>
                            <td class="text-end">{{ $account['engagement_rate'] !== null ? number_format($account['engagement_rate'], 2) : '—' }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @else
        <div class="table-responsive">
            <table class="table table-sm align-middle">
                <thead>
                    <tr>
                        <th>Influencer</th><th>Campaign</th><th>Brand</th><th>Agency</th>
                        <th class="text-end">Rate</th><th class="text-end">Content</th><th class="text-end">Views</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach(array_slice($preview['engagements'], 0, 50) as $engagement)
                        <tr>
                            <td class="fw-semibold">{{ $engagement['influencer'] }}</td>
                            <td>{{ $engagement['campaign'] }}</td>
                            <td>{{ $engagement['brand'] }}</td>
                            <td>{{ $engagement['agency'] }}</td>
                            <td class="text-end">৳{{ number_format((float) $engagement['total_amount']) }}</td>
                            <td class="text-end">{{ count($engagement['deliverables']) }}</td>
                            <td class="text-end">
                                {{ number_format(collect($engagement['deliverables'])->sum('views')) }}
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @if(count($preview['engagements']) > 50)
            <p class="text-muted small mb-0">Showing the first 50 of {{ count($preview['engagements']) }} engagements.</p>
        @endif
    @endif
</div>

<div class="d-flex justify-content-between align-items-center mb-5">
    <form action="{{ route('imports.destroy', $batch) }}" method="POST"
          onsubmit="return confirm('Discard this upload? The file will be deleted.')">
        @csrf
        @method('DELETE')
        <button type="submit" class="btn btn-outline-danger">
            <i class="fas fa-trash me-2"></i>Discard upload
        </button>
    </form>

    @if($committed)
        <span class="text-success fw-semibold">
            <i class="fas fa-circle-check me-2"></i>Already imported
            @if(!empty($batch->summary['written']))
                — {{ implode(', ', array_map(fn ($count, $label) => $count.' '.str_replace('_', ' ', $label), $batch->summary['written'], array_keys($batch->summary['written']))) }}
            @endif
        </span>
    @else
        <form action="{{ route('imports.confirm', $batch) }}" method="POST">
            @csrf
            <button type="submit" class="btn btn-primary btn-lg"
                    @disabled($preview['missing_columns'] || ($preview['row_count'] - $preview['error_count']) < 1)>
                <i class="fas fa-check me-2"></i>
                Import {{ $isSocial ? number_format($stats['accounts']).' accounts' : number_format($stats['engagements']).' engagements' }}
            </button>
        </form>
    @endif
</div>
@endsection
