@php
    $name = fn ($field) => "social_accounts[{$index}][{$field}]";
    $key = fn ($field) => "social_accounts.{$index}.{$field}";
    $val = fn ($field) => $row[$field] ?? null;
@endphp

<div class="border rounded-3 p-3 mb-3" data-row>
    <div class="row g-3 align-items-end">
        <div class="col-md-2">
            <label class="form-label small fw-semibold">Platform *</label>
            <select class="form-select @error($key('platform')) is-invalid @enderror" name="{{ $name('platform') }}">
                @foreach($platforms as $platform)
                    <option value="{{ $platform }}" @selected($val('platform') === $platform)>{{ ucfirst($platform) }}</option>
                @endforeach
            </select>
            @error($key('platform'))<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="col-md-3">
            <label class="form-label small fw-semibold">Handle *</label>
            <input type="text" class="form-control @error($key('handle')) is-invalid @enderror"
                   name="{{ $name('handle') }}" value="{{ $val('handle') }}" placeholder="@username">
            @error($key('handle'))<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="col-md-3">
            <label class="form-label small fw-semibold">Profile URL</label>
            <input type="url" class="form-control @error($key('url')) is-invalid @enderror"
                   name="{{ $name('url') }}" value="{{ $val('url') }}" placeholder="https://...">
            @error($key('url'))<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="col-6 col-md-2">
            <label class="form-label small fw-semibold">Followers</label>
            <input type="number" min="0" class="form-control @error($key('followers')) is-invalid @enderror"
                   name="{{ $name('followers') }}" value="{{ $val('followers') }}" placeholder="0">
            @error($key('followers'))<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="col-4 col-md-1">
            <label class="form-label small fw-semibold">ER %</label>
            <input type="number" step="0.01" min="0" max="100"
                   class="form-control @error($key('engagement_rate')) is-invalid @enderror"
                   name="{{ $name('engagement_rate') }}" value="{{ $val('engagement_rate') }}" placeholder="0.0">
            @error($key('engagement_rate'))<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="col-2 col-md-1 text-end">
            <button type="button" class="btn btn-outline-danger" data-remove-row title="Remove">
                <i class="fas fa-trash"></i>
            </button>
        </div>
    </div>
</div>
