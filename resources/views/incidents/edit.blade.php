@extends('layouts.app')
@section('title', 'Edit Incident')

@section('content')

<div class="page-header">
  <div>
    <div class="page-title">Edit Incident Report</div>
    <div class="page-subtitle">Update the details of report #{{ $incident->id }}</div>
  </div>
  <a href="{{ route('incidents.show', $incident) }}" class="btn btn-ghost">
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

    <form method="POST" action="{{ route('incidents.update', $incident) }}" enctype="multipart/form-data">
      @csrf @method('PUT')

      <div class="form-group">
        <label class="form-label">Incident Title *</label>
        <input type="text" name="title" value="{{ old('title', $incident->title) }}"
               class="form-control {{ $errors->has('title') ? 'is-invalid':'' }}" required>
        @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
      </div>

      <div style="display:grid;grid-template-columns:1fr 1fr;gap:20px;">
        <div class="form-group" style="margin-bottom:0;">
          <label class="form-label">Category *</label>
          <div class="select-wrap">
            <select name="category" class="form-control {{ $errors->has('category') ? 'is-invalid':'' }}" required>
              @foreach(['harassment'=>'Harassment','stalking'=>'Stalking','assault'=>'Assault','unsafe_area'=>'Unsafe Area','suspicious_activity'=>'Suspicious Activity','other'=>'Other'] as $val=>$lbl)
                <option value="{{ $val }}" {{ old('category',$incident->category)==$val ? 'selected':'' }}>{{ $lbl }}</option>
              @endforeach
            </select>
          </div>
          @error('category')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="form-group" style="margin-bottom:0;">
          <label class="form-label">Location *</label>
          <input type="text" name="location" value="{{ old('location', $incident->location) }}"
                 class="form-control {{ $errors->has('location') ? 'is-invalid':'' }}" required>
          @error('location')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
      </div>

      <div class="form-group" style="margin-top:20px;">
        <label class="form-label">Date & Time of Incident *</label>
        <input type="datetime-local" name="incident_datetime"
               value="{{ old('incident_datetime', $incident->incident_datetime->format('Y-m-d\TH:i')) }}"
               class="form-control {{ $errors->has('incident_datetime') ? 'is-invalid':'' }}"
               max="{{ now()->format('Y-m-d\TH:i') }}" required>
        @error('incident_datetime')<div class="invalid-feedback">{{ $message }}</div>@enderror
      </div>

      <div class="form-group">
        <label class="form-label">Description *</label>
        <textarea name="description" rows="5"
                  class="form-control {{ $errors->has('description') ? 'is-invalid':'' }}" required>{{ old('description', $incident->description) }}</textarea>
        @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
      </div>

      @if($incident->image)
        <div class="form-group">
          <label class="form-label">Current Evidence Image</label>
          <img src="{{ asset('storage/'.$incident->image) }}" alt="Evidence" style="max-width:100%;max-height:300px;border-radius:var(--radius-sm);border:1px solid var(--border);display:block;">
        </div>
      @endif

      <div class="form-group">
        <label class="form-label">{{ $incident->image ? 'Replace Image' : 'Evidence Image' }} (optional)</label>
        <input type="file" name="image" class="form-control {{ $errors->has('image') ? 'is-invalid':'' }}"
               accept="image/jpeg,image/png,image/jpg,image/gif">
        <div style="font-size:.75rem;color:var(--muted);margin-top:6px;">Max 2MB — JPEG, PNG, JPG or GIF only.</div>
        @error('image')<div class="invalid-feedback">{{ $message }}</div>@enderror
      </div>

      <div style="display:flex;gap:12px;margin-top:8px;">
        <button type="submit" class="btn btn-primary">Save Changes</button>
        <a href="{{ route('incidents.show', $incident) }}" class="btn btn-ghost">Cancel</a>
      </div>
    </form>
  </div>
</div>

@endsection
