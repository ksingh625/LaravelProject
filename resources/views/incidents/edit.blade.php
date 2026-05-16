@extends('layouts.app')

@section('title', 'Edit Incident')

@section('content')
<div class="page-header">
    <h2>✏️ Edit Incident Report</h2>
    <a href="{{ route('incidents.show', $incident) }}" class="btn btn-outline btn-sm">← Back</a>
</div>

<div class="card" style="max-width:750px;">
    @if($errors->any())
        <div class="alert alert-danger">
            <ul style="margin:0; padding-left:16px;">
                @foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('incidents.update', $incident) }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label class="form-label">Title *</label>
            <input type="text" name="title" value="{{ old('title', $incident->title) }}"
                   class="form-control {{ $errors->has('title') ? 'is-invalid' : '' }}" required>
            @error('title') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div style="display:grid; grid-template-columns:1fr 1fr; gap:16px;">
            <div class="form-group">
                <label class="form-label">Category *</label>
                <select name="category" class="form-control {{ $errors->has('category') ? 'is-invalid' : '' }}" required>
                    @foreach(['harassment','stalking','assault','unsafe_area','suspicious_activity','other'] as $cat)
                        <option value="{{ $cat }}" {{ old('category', $incident->category) == $cat ? 'selected' : '' }}>
                            {{ ucfirst(str_replace('_', ' ', $cat)) }}
                        </option>
                    @endforeach
                </select>
                @error('category') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="form-group">
                <label class="form-label">Location *</label>
                <input type="text" name="location" value="{{ old('location', $incident->location) }}"
                       class="form-control {{ $errors->has('location') ? 'is-invalid' : '' }}" required>
                @error('location') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
        </div>

        <div class="form-group">
            <label class="form-label">Incident Date & Time *</label>
            <input type="datetime-local" name="incident_datetime"
                   value="{{ old('incident_datetime', $incident->incident_datetime->format('Y-m-d\TH:i')) }}"
                   class="form-control {{ $errors->has('incident_datetime') ? 'is-invalid' : '' }}"
                   max="{{ now()->format('Y-m-d\TH:i') }}" required>
            @error('incident_datetime') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="form-group">
            <label class="form-label">Description *</label>
            <textarea name="description" rows="5"
                      class="form-control {{ $errors->has('description') ? 'is-invalid' : '' }}" required>{{ old('description', $incident->description) }}</textarea>
            @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        @if($incident->image)
        <div class="form-group">
            <label class="form-label">Current Image</label><br>
            <img src="{{ asset('storage/' . $incident->image) }}" class="incident-img" alt="Incident image">
        </div>
        @endif

        <div class="form-group">
            <label class="form-label">Replace Image (optional)</label>
            <input type="file" name="image" class="form-control {{ $errors->has('image') ? 'is-invalid' : '' }}"
                   accept="image/jpeg,image/png,image/jpg,image/gif">
            @error('image') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div style="display:flex; gap:10px;">
            <button type="submit" class="btn btn-primary">{{ __('messages.save') }}</button>
            <a href="{{ route('incidents.show', $incident) }}" class="btn btn-outline">{{ __('messages.cancel') }}</a>
        </div>
    </form>
</div>
@endsection
