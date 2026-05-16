@extends('layouts.app')

@section('title', 'Admin Dashboard')

@section('content')
<div class="page-header">
    <h2>📊 {{ __('messages.admin_panel') }}</h2>
    <span style="color:var(--text-muted); font-size:0.88rem;">Logged in as: <strong>{{ auth()->user()->name }}</strong></span>
</div>

{{-- Stats --}}
<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-num">{{ $totalIncidents }}</div>
        <div class="stat-label">Total Incidents</div>
    </div>
    <div class="stat-card">
        <div class="stat-num" style="color:var(--warning);">{{ $pendingCount }}</div>
        <div class="stat-label">Pending</div>
    </div>
    <div class="stat-card">
        <div class="stat-num" style="color:var(--success);">{{ $resolvedCount }}</div>
        <div class="stat-label">Resolved</div>
    </div>
    <div class="stat-card">
        <div class="stat-num" style="color:var(--info);">{{ $totalUsers }}</div>
        <div class="stat-label">Students</div>
    </div>
</div>

{{-- All Incidents Table --}}
<div class="card">
    <div class="card-header">
        <span class="card-title">📋 All Incident Reports</span>
        <a href="{{ route('incidents.index') }}" class="btn btn-outline btn-sm">View Full List</a>
    </div>

    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Title</th>
                    <th>Reported By</th>
                    <th>Category</th>
                    <th>Location</th>
                    <th>Status</th>
                    <th>Date</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($incidents as $incident)
                <tr>
                    <td>{{ $incident->id }}</td>
                    <td>
                        <strong>{{ $incident->title }}</strong>
                        @if($incident->is_anonymous)
                            <span class="badge badge-dismissed" style="margin-left:4px;">Anonymous</span>
                        @endif
                    </td>
                    <td>{{ $incident->is_anonymous ? '— Anonymous —' : optional($incident->user)->name }}</td>
                    <td>{{ ucfirst(str_replace('_', ' ', $incident->category)) }}</td>
                    <td>{{ $incident->location }}</td>
                    <td><span class="badge {{ $incident->statusClass() }}">{{ $incident->statusLabel() }}</span></td>
                    <td>{{ $incident->created_at->format('d M Y') }}</td>
                    <td style="display:flex; gap:4px; flex-wrap:wrap;">
                        <a href="{{ route('incidents.show', $incident) }}" class="btn btn-info btn-sm">View</a>

                        {{-- Update Status Form --}}
                        <form method="POST" action="{{ route('admin.incidents.status', $incident) }}" style="display:inline;">
                            @csrf @method('PATCH')
                            <select name="status" onchange="this.form.submit()" class="form-control" style="padding:4px 6px; font-size:0.8rem; width:auto; display:inline;">
                                <option value="pending"      {{ $incident->status == 'pending'      ? 'selected' : '' }}>Pending</option>
                                <option value="under_review" {{ $incident->status == 'under_review' ? 'selected' : '' }}>Under Review</option>
                                <option value="resolved"     {{ $incident->status == 'resolved'     ? 'selected' : '' }}>Resolved</option>
                                <option value="dismissed"    {{ $incident->status == 'dismissed'    ? 'selected' : '' }}>Dismissed</option>
                            </select>
                        </form>

                        <form method="POST" action="{{ route('incidents.destroy', $incident) }}" style="display:inline;"
                              onsubmit="return confirm('Delete this incident report?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="8" style="text-align:center; color:var(--text-muted);">{{ __('messages.no_records') }}</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="pagination-wrapper">
        {{ $incidents->links() }}
    </div>
</div>
@endsection
