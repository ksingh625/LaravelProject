@extends('layouts.app')

@section('title', $incident->title)

@section('content')
<div class="page-header">
    <h2>🔍 Incident Details</h2>
    <div style="display:flex; gap:8px;">
        @if(auth()->user()->isAdmin() || $incident->user_id == auth()->id())
            <a href="{{ route('incidents.edit', $incident) }}" class="btn btn-warning btn-sm">✏️ Edit</a>
            <form method="POST" action="{{ route('incidents.destroy', $incident) }}"
                  onsubmit="return confirm('Delete this report permanently?')">
                @csrf @method('DELETE')
                <button type="submit" class="btn btn-danger btn-sm">🗑️ Delete</button>
            </form>
        @endif
        <a href="{{ route('incidents.index') }}" class="btn btn-outline btn-sm">← Back</a>
    </div>
</div>

<div class="card" style="max-width:800px;">
    {{-- Header --}}
    <div style="display:flex; align-items:flex-start; justify-content:space-between; margin-bottom:20px; flex-wrap:wrap; gap:10px;">
        <div>
            <h3 style="font-size:1.3rem;">{{ $incident->title }}</h3>
            <div style="margin-top:6px; display:flex; gap:8px; flex-wrap:wrap;">
                <span class="badge {{ $incident->statusClass() }}">{{ $incident->statusLabel() }}</span>
                <span class="badge badge-review">{{ ucfirst(str_replace('_', ' ', $incident->category)) }}</span>
                @if($incident->is_anonymous)
                    <span class="badge badge-dismissed">🕵️ Anonymous</span>
                @endif
            </div>
        </div>
        <div style="text-align:right; font-size:0.85rem; color:var(--text-muted);">
            Reported: {{ $incident->created_at->format('d M Y, h:i A') }}
        </div>
    </div>

    {{-- Details Grid --}}
    <div style="display:grid; grid-template-columns:1fr 1fr; gap:16px; margin-bottom:20px;">
        <div>
            <div class="form-label">📍 Location</div>
            <p style="font-weight:500;">{{ $incident->location }}</p>
        </div>
        <div>
            <div class="form-label">🕐 Incident Date & Time</div>
            <p style="font-weight:500;">{{ $incident->incident_datetime->format('d M Y, h:i A') }}</p>
        </div>
        <div>
            <div class="form-label">👤 Reported By</div>
            <p style="font-weight:500;">
                {{ $incident->is_anonymous ? '— Anonymous Reporter —' : optional($incident->user)->name }}
            </p>
        </div>
        <div>
            <div class="form-label">📂 Category</div>
            <p style="font-weight:500;">{{ ucfirst(str_replace('_', ' ', $incident->category)) }}</p>
        </div>
    </div>

    {{-- Description --}}
    <div style="margin-bottom:20px;">
        <div class="form-label">📝 Description</div>
        <div style="background:var(--bg); border-radius:8px; padding:16px; line-height:1.7;">
            {{ $incident->description }}
        </div>
    </div>

    {{-- Image --}}
    @if($incident->image)
    <div>
        <div class="form-label">🖼️ Attached Image</div>
        <img src="{{ asset('storage/' . $incident->image) }}" class="incident-img" alt="Incident evidence image">
    </div>
    @endif

    {{-- Admin Status Update --}}
    @if(auth()->user()->isAdmin())
    <div style="margin-top:24px; padding-top:20px; border-top:1px solid var(--border);">
        <div class="form-label">🔧 Update Status</div>
        <form method="POST" action="{{ route('admin.incidents.status', $incident) }}" style="display:flex; gap:10px; align-items:center;">
            @csrf @method('PATCH')
            <select name="status" class="form-control" style="max-width:220px;">
                <option value="pending"      {{ $incident->status == 'pending'      ? 'selected' : '' }}>Pending</option>
                <option value="under_review" {{ $incident->status == 'under_review' ? 'selected' : '' }}>Under Review</option>
                <option value="resolved"     {{ $incident->status == 'resolved'     ? 'selected' : '' }}>Resolved</option>
                <option value="dismissed"    {{ $incident->status == 'dismissed'    ? 'selected' : '' }}>Dismissed</option>
            </select>
            <button type="submit" class="btn btn-success btn-sm">Update Status</button>
        </form>
    </div>
    @endif
</div>
@endsection
