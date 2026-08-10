@php
    $name = fn ($field) => "deliverables[{$index}][{$field}]";
    $key = fn ($field) => "deliverables.{$index}.{$field}";
    $val = fn ($field) => $row[$field] ?? null;
@endphp

<div class="border rounded-3 p-3 p-lg-4 mb-3 bg-light bg-opacity-50" data-row>
    <input type="hidden" name="{{ $name('id') }}" value="{{ $val('id') }}">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <span class="badge bg-secondary-subtle text-secondary-emphasis">Content piece</span>
        <button type="button" class="btn btn-sm btn-outline-danger" data-remove-row>
            <i class="fas fa-trash me-1"></i>Remove
        </button>
    </div>

    <div class="row g-3">
        <div class="col-md-4">
            <label class="form-label small fw-semibold">Title *</label>
            <input type="text" class="form-control @error($key('title')) is-invalid @enderror"
                   name="{{ $name('title') }}" value="{{ $val('title') }}" placeholder="e.g. Content 1 — Facebook">
            @error($key('title'))<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="col-md-3">
            <label class="form-label small fw-semibold">Type *</label>
            <input type="text" class="form-control @error($key('type')) is-invalid @enderror"
                   name="{{ $name('type') }}" list="content-type-options"
                   value="{{ $val('type') ?? 'Reel' }}" placeholder="e.g. Event Reel">
            <datalist id="content-type-options">
                <option value="Reel"></option>
                <option value="Event Reel"></option>
                <option value="Product Review"></option>
                <option value="Static Post"></option>
                <option value="Story"></option>
                <option value="Video"></option>
                <option value="Live"></option>
            </datalist>
            @error($key('type'))<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="col-md-2">
            <label class="form-label small fw-semibold">Platform</label>
            <select class="form-select @error($key('platform')) is-invalid @enderror" name="{{ $name('platform') }}">
                <option value="">—</option>
                @foreach($platforms as $platform)
                    <option value="{{ $platform }}" @selected($val('platform') === $platform)>{{ ucfirst($platform) }}</option>
                @endforeach
            </select>
            @error($key('platform'))<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="col-md-3">
            <label class="form-label small fw-semibold">Status *</label>
            <select class="form-select @error($key('status')) is-invalid @enderror" name="{{ $name('status') }}">
                @foreach($statuses as $status)
                    <option value="{{ $status }}" @selected(($val('status') ?? 'pending') === $status)>
                        {{ ucfirst(str_replace('_', ' ', $status)) }}
                    </option>
                @endforeach
            </select>
            @error($key('status'))<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="col-md-3">
            <label class="form-label small fw-semibold">Due date</label>
            <input type="date" class="form-control @error($key('due_date')) is-invalid @enderror"
                   name="{{ $name('due_date') }}" value="{{ $val('due_date') }}">
            @error($key('due_date'))<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="col-md-3">
            <label class="form-label small fw-semibold">Published on</label>
            <input type="date" class="form-control @error($key('published_at')) is-invalid @enderror"
                   name="{{ $name('published_at') }}" value="{{ $val('published_at') }}">
            @error($key('published_at'))<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="col-md-6">
            <label class="form-label small fw-semibold">Content URL</label>
            <input type="url" class="form-control @error($key('content_url')) is-invalid @enderror"
                   name="{{ $name('content_url') }}" value="{{ $val('content_url') }}"
                   placeholder="https://www.facebook.com/reel/...">
            @error($key('content_url'))<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        @foreach(['views' => 'Views', 'reach' => 'Reach', 'likes' => 'Likes', 'comments' => 'Comments', 'shares' => 'Shares'] as $metric => $label)
            <div class="col-6 col-md-4 col-lg-2">
                <label class="form-label small fw-semibold">{{ $label }}</label>
                <input type="number" min="0" class="form-control @error($key($metric)) is-invalid @enderror"
                       name="{{ $name($metric) }}" value="{{ $val($metric) }}" placeholder="0">
                @error($key($metric))<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
        @endforeach

        <div class="col-12 col-lg-2">
            <label class="form-label small fw-semibold">Notes</label>
            <input type="text" class="form-control @error($key('notes')) is-invalid @enderror"
                   name="{{ $name('notes') }}" value="{{ $val('notes') }}" placeholder="Optional">
            @error($key('notes'))<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
    </div>
</div>
