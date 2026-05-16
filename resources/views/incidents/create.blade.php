@extends('layouts.app')
@section('title', 'Report an Incident')

@section('content')

<div class="page-header">
  <div>
    <div class="page-title">Report an Incident</div>
    <div class="page-subtitle">Submit a new safety concern for campus review</div>
  </div>
  <a href="{{ route('incidents.index') }}" class="btn btn-ghost">
    <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><path d="m15 18-6-6 6-6"/></svg>
    Back
  </a>
</div>

<div style="max-width:780px;">
  <div class="card">
    @if($errors->any())
      <div class="alert alert-danger" style="margin-bottom:24px;">
        <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
        <ul style="margin:0;padding-left:16px;">
          @foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach
        </ul>
      </div>
    @endif

    <form method="POST" action="{{ route('incidents.store') }}" enctype="multipart/form-data">
      @csrf

      <div class="form-group">
        <label class="form-label" for="title">Incident Title *</label>
        <input id="title" type="text" name="title" value="{{ old('title') }}"
               class="form-control {{ $errors->has('title') ? 'is-invalid':'' }}"
               placeholder="Brief description of what happened">
        @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
      </div>

      <div style="display:grid;grid-template-columns:1fr 1fr;gap:20px;">
        <div class="form-group" style="margin-bottom:0;">
          <label class="form-label" for="category">Category *</label>
          <div class="select-wrap">
            <select id="category" name="category" class="form-control {{ $errors->has('category') ? 'is-invalid':'' }}" required>
              <option value="">Select a category…</option>
              @foreach([
                'harassment'          => 'Harassment',
                'stalking'            => 'Stalking',
                'assault'             => 'Assault',
                'unsafe_area'         => 'Unsafe Area',
                'suspicious_activity' => 'Suspicious Activity',
                'other'               => 'Other',
              ] as $val => $label)
                <option value="{{ $val }}" {{ old('category')==$val ? 'selected':'' }}>{{ $label }}</option>
              @endforeach
            </select>
          </div>
          @error('category')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="form-group" style="margin-bottom:0;">
          <label class="form-label" for="location">Location *</label>
          <input id="location" type="text" name="location" value="{{ old('location') }}"
                 class="form-control {{ $errors->has('location') ? 'is-invalid':'' }}"
                 placeholder="e.g. Main Library, Hostel B">
          @error('location')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
      </div>

      <div class="form-group" style="margin-top:20px;">
        <label class="form-label" for="incident_datetime">Date & Time of Incident *</label>
        <input id="incident_datetime" type="datetime-local" name="incident_datetime"
               value="{{ old('incident_datetime') }}"
               class="form-control {{ $errors->has('incident_datetime') ? 'is-invalid':'' }}"
               max="{{ now()->format('Y-m-d\TH:i') }}" required>
        @error('incident_datetime')<div class="invalid-feedback">{{ $message }}</div>@enderror
      </div>

      <div class="form-group">
        <label class="form-label" for="description">Description *</label>
        <textarea id="description" name="description" rows="5"
                  class="form-control {{ $errors->has('description') ? 'is-invalid':'' }}"
                  placeholder="Describe what happened in detail (minimum 20 characters)…" required>{{ old('description') }}</textarea>
        @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
      </div>

      <div class="form-group">
        <label class="form-label" for="image">Evidence Image (optional)</label>
        <input id="image" type="file" name="image"
               class="form-control {{ $errors->has('image') ? 'is-invalid':'' }}"
               accept="image/jpeg,image/png,image/jpg,image/gif">
        <div style="font-size:.75rem;color:var(--muted);margin-top:6px;">Max 2MB — JPEG, PNG, JPG or GIF only.</div>
        @error('image')<div class="invalid-feedback">{{ $message }}</div>@enderror
      </div>

      {{-- Anonymous toggle --}}
      <div class="form-group">
        <label class="check-group" for="is_anonymous" style="cursor:pointer;">
          <input type="checkbox" id="is_anonymous" name="is_anonymous" value="1" {{ old('is_anonymous') ? 'checked':'' }}>
          <div>
            <div class="check-group-label">Report Anonymously</div>
            <div class="check-group-desc">Your name will be completely hidden from the report.</div>
          </div>
        </label>
      </div>

      <div style="display:flex;gap:12px;margin-top:8px;">
        <button type="submit" class="btn btn-primary">Submit Report</button>
        <a href="{{ route('incidents.index') }}" class="btn btn-ghost">Cancel</a>
      </div>
    </form>
  </div>
</div>

@endsection
