{{-- File: resources/views/imports/index.blade.php --}}
@extends('home.home')

@section('title', 'Import Campaign Data - Influence Hub')
@section('page-title', 'Import Campaign Data')

@section('content')
<div class="row g-4">
    <div class="col-lg-7">
        <div class="bg-white rounded-3 shadow-sm p-4 p-lg-5 h-100">
            <h5 class="mb-1"><i class="fas fa-file-import me-2 text-primary"></i>Upload a file</h5>
            <p class="text-muted small">
                CSV, XLSX or XLS. Nothing is saved until you review the preview on the next screen.
            </p>

            <form action="{{ route('imports.store') }}" method="POST" enctype="multipart/form-data" class="mt-4">
                @csrf

                <label class="form-label fw-semibold">What is in this file?</label>
                <div class="row g-3 mb-4">
                    <div class="col-md-6">
                        <input type="radio" class="btn-check" name="type" id="type-campaign"
                               value="campaign_data" {{ old('type', 'campaign_data') === 'campaign_data' ? 'checked' : '' }}>
                        <label class="btn btn-outline-primary w-100 py-3 text-start" for="type-campaign">
                            <i class="fas fa-bullhorn me-2"></i><strong>Campaign data</strong>
                            <div class="small text-muted">Engagements, rates, content pieces, metrics</div>
                        </label>
                    </div>
                    <div class="col-md-6">
                        <input type="radio" class="btn-check" name="type" id="type-social"
                               value="social_accounts" {{ old('type') === 'social_accounts' ? 'checked' : '' }}>
                        <label class="btn btn-outline-info w-100 py-3 text-start" for="type-social">
                            <i class="fas fa-hashtag me-2"></i><strong>Social accounts</strong>
                            <div class="small text-muted">Handles, followers, engagement rate</div>
                        </label>
                    </div>
                </div>

                <div class="mb-4">
                    <label for="file" class="form-label fw-semibold">File *</label>
                    <input type="file" class="form-control form-control-lg @error('file') is-invalid @enderror"
                           id="file" name="file" accept=".csv,.txt,.xlsx,.xls" required>
                    @error('file')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    <div class="form-text">Max 20 MB. The first non-empty row is treated as the header row.</div>
                </div>

                <button type="submit" class="btn btn-primary btn-lg">
                    <i class="fas fa-upload me-2"></i>Upload &amp; preview
                </button>
                <a href="{{ route('submissions.create') }}" class="btn btn-link">or enter one engagement by hand</a>
            </form>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="bg-white rounded-3 shadow-sm p-4 p-lg-5 h-100">
            <h5 class="mb-1"><i class="fas fa-download me-2 text-success"></i>Templates</h5>
            <p class="text-muted small">Pre-filled with the exact column names and one example row.</p>

            <div class="list-group mb-4">
                <div class="list-group-item">
                    <div class="fw-semibold mb-2">Campaign data</div>
                    <a href="{{ route('imports.template', ['type' => 'campaign_data', 'format' => 'xlsx']) }}" class="btn btn-sm btn-success me-1">
                        <i class="fas fa-file-excel me-1"></i>XLSX
                    </a>
                    <a href="{{ route('imports.template', ['type' => 'campaign_data', 'format' => 'csv']) }}" class="btn btn-sm btn-outline-success">
                        <i class="fas fa-file-csv me-1"></i>CSV
                    </a>
                </div>
                <div class="list-group-item">
                    <div class="fw-semibold mb-2">Influencer social accounts</div>
                    <a href="{{ route('imports.template', ['type' => 'social_accounts', 'format' => 'xlsx']) }}" class="btn btn-sm btn-info me-1">
                        <i class="fas fa-file-excel me-1"></i>XLSX
                    </a>
                    <a href="{{ route('imports.template', ['type' => 'social_accounts', 'format' => 'csv']) }}" class="btn btn-sm btn-outline-info">
                        <i class="fas fa-file-csv me-1"></i>CSV
                    </a>
                </div>
            </div>

            <div class="accordion" id="columnHelp">
                <div class="accordion-item">
                    <h2 class="accordion-header">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#columns-campaign">
                            Campaign data columns
                        </button>
                    </h2>
                    <div id="columns-campaign" class="accordion-collapse collapse" data-bs-parent="#columnHelp">
                        <div class="accordion-body small">
                            <p class="mb-2"><strong>Required:</strong> business_unit, brand, agency, campaign, influencer.</p>
                            <p class="mb-2"><strong>All columns:</strong></p>
                            <code class="d-block mb-3">{{ implode(', ', $campaignColumns) }}</code>
                            <p class="mb-1">One row per post per platform. Rows sharing the same five dimensions are merged into one engagement.</p>
                            <p class="mb-0 text-muted">
                                Common alternative headers are understood too — <em>BU</em>, <em>Total Amount</em>,
                                <em>Creator</em>, <em>Link</em>, <em>Impressions</em>, <em>Reactions</em>, and so on.
                            </p>
                        </div>
                    </div>
                </div>
                <div class="accordion-item">
                    <h2 class="accordion-header">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#columns-social">
                            Social account columns
                        </button>
                    </h2>
                    <div id="columns-social" class="accordion-collapse collapse" data-bs-parent="#columnHelp">
                        <div class="accordion-body small">
                            <p class="mb-2"><strong>Required:</strong> influencer, platform, handle.</p>
                            <code class="d-block">{{ implode(', ', $socialColumns) }}</code>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="bg-white rounded-3 shadow-sm p-4 p-lg-5 mt-4">
    <h5 class="mb-4"><i class="fas fa-clock-rotate-left me-2 text-secondary"></i>Upload history</h5>

    @if($batches->isEmpty())
        <p class="text-muted mb-0">No uploads yet.</p>
    @else
        <div class="table-responsive">
            <table class="table align-middle">
                <thead>
                    <tr>
                        <th>File</th>
                        <th>Type</th>
                        <th class="text-end">Rows</th>
                        <th class="text-end">Errors</th>
                        <th>Status</th>
                        <th>Uploaded by</th>
                        <th>When</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($batches as $batch)
                        <tr>
                            <td class="fw-semibold">{{ $batch->original_name }}</td>
                            <td>{{ $batch->typeLabel() }}</td>
                            <td class="text-end">{{ number_format($batch->row_count) }}</td>
                            <td class="text-end">
                                @if($batch->error_count)
                                    <span class="text-danger">{{ number_format($batch->error_count) }}</span>
                                @else
                                    <span class="text-muted">0</span>
                                @endif
                            </td>
                            <td>
                                @php
                                    $badge = match($batch->status) {
                                        'committed' => 'success',
                                        'failed' => 'danger',
                                        default => 'warning',
                                    };
                                @endphp
                                <span class="badge bg-{{ $badge }}">{{ ucfirst($batch->status) }}</span>
                            </td>
                            <td>{{ $batch->user?->name }}{{ $batch->agency ? ' · '.$batch->agency->name : '' }}</td>
                            <td>{{ $batch->created_at->diffForHumans() }}</td>
                            <td class="text-end">
                                <a href="{{ route('imports.show', $batch) }}" class="btn btn-sm btn-outline-primary">
                                    {{ $batch->status === 'committed' ? 'Report' : 'Review' }}
                                </a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        {{ $batches->links() }}
    @endif
</div>
@endsection
