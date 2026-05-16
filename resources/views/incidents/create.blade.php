@extends('layouts.app')

@section('title', __('messages.report_incident'))

@section('content')
<div class="page-header">
    <h2>➕ {{ __('messages.report_incident') }}</h2>
    <a href="{{ route('incidents.index') }}" class="btn btn-outline btn-sm">← {{ __('messages.back') }}</a>
</div>

<div class="card" style="max-width:750px;">
    @if($errors->any())
        <div class="alert alert-danger">
            <ul style="margin:0; padding-left:16px;">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- CSRF protection is applied via @csrf directive --}}
    <form method="POST" action="{{ route('incidents.store') }}" enctype="multipart/form-data">
        @csrf

        <div class="form-group">
            <label class="form-label" for="title">{{ __('messages.title') }} *</label>
            <input id="title" type="text" name="title" value="{{ old('title') }}"
                   class="form-control {{ $errors->has('title') ? 'is-invalid' : '' }}"
                   placeholder="Brief title of the incident" required>
            @error('title') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div style="display:grid; grid-template-columns:1fr 1fr; gap:16px;">
            <div class="form-group">
                <label class="form-label" for="category">{{ __('messages.category') }} *</label>
                <select id="category" name="category" class="form-control {{ $errors->has('category') ? 'is-invalid' : '' }}" required>
                    <option value="">Select category…</option>
                    <option value="harassment"          {{ old('category') == 'harassment'          ? 'selected' : '' }}>Harassment</option>
                    <option value="stalking"            {{ old('category') == 'stalking'            ? 'selected' : '' }}>Stalking</option>
                    <option value="assault"             {{ old('category') == 'assault'             ? 'selected' : '' }}>Assault</option>
                    <option value="unsafe_area"         {{ old('category') == 'unsafe_area'         ? 'selected' : '' }}>Unsafe Area</option>
                    <option value="suspicious_activity" {{ old('category') == 'suspicious_activity' ? 'selected' : '' }}>Suspicious Activity</option>
                    <option value="other"               {{ old('category') == 'other'               ? 'selected' : '' }}>Other</option>
                </select>
                @error('category') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="form-group">
                <label class="form-label" for="location">{{ __('messages.location') }} *</label>
                <input id="location" type="text" name="location" value="{{ old('location') }}"
                       class="form-control {{ $errors->has('location') ? 'is-invalid' : '' }}"
                       placeholder="e.g. Main Library, Hostel B" required>
                @error('location') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
        </div>

        <div class="form-group">
            <label class="form-label" for="incident_datetime">{{ __('messages.incident_date') }} *</label>
            <input id="incident_datetime" type="datetime-local" name="incident_datetime"
                   value="{{ old('incident_datetime') }}"
                   class="form-control {{ $errors->has('incident_datetime') ? 'is-invalid' : '' }}"
                   max="{{ now()->format('Y-m-d\TH:i') }}" required>
            @error('incident_datetime') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="form-group">
            <label class="form-label" for="description">{{ __('messages.description') }} *</label>
            <textarea id="description" name="description" rows="5"
                      class="form-control {{ $errors->has('description') ? 'is-invalid' : '' }}"
                      placeholder="Describe what happened in detail (minimum 20 characters)…" required>{{ old('description') }}</textarea>
            @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="form-group">
            <label class="form-label" for="image">Upload Image (optional)</label>
            <input id="image" type="file" name="image" class="form-control {{ $errors->has('image') ? 'is-invalid' : '' }}"
                   accept="image/jpeg,image/png,image/jpg,image/gif">
            <small style="color:var(--text-muted); font-size:0.8rem;">Max 2MB. JPEG, PNG, JPG or GIF only.</small>
            @error('image') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="form-check" style="margin-bottom:22px; padding:14px; background:var(--primary-light); border-radius:8px;">
            <input type="checkbox" id="is_anonymous" name="is_anonymous" value="1"
                   {{ old('is_anonymous') ? 'checked' : '' }}>
            <label for="is_anonymous" style="font-weight:500;">
                🕵️ {{ __('messages.anonymous_report') }}
                <small style="display:block; font-weight:400; color:var(--text-muted);">Your name will be hidden from the report.</small>
            </label>
        </div>

        <div style="display:flex; gap:10px;">
            <button type="submit" class="btn btn-accent">🚨 {{ __('messages.submit') }}</button>
            <a href="{{ route('incidents.index') }}" class="btn btn-outline">{{ __('messages.cancel') }}</a>
        </div>
    </form>
</div>
@endsection
