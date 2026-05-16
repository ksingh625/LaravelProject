@extends('layouts.app')

@section('title', __('messages.all_incidents'))

@section('content')
<div class="page-header">
    <h2>📋 {{ auth()->user()->isAdmin() ? __('messages.all_incidents') : __('messages.my_incidents') }}</h2>
    @if(!auth()->user()->isAdmin())
        <a href="{{ route('incidents.create') }}" class="btn btn-accent">➕ {{ __('messages.report_incident') }}</a>
    @endif
</div>

{{-- Filter Bar --}}
<form method="GET" action="{{ route('incidents.index') }}">
    <div class="filter-bar">
        <div class="form-group">
            <label class="form-label">Search</label>
            <input type="text" name="search" class="form-control" placeholder="Title or location…" value="{{ request('search') }}">
        </div>
        <div class="form-group">
            <label class="form-label">{{ __('messages.status') }}</label>
            <select name="status" class="form-control">
                <option value="">All Statuses</option>
                <option value="pending"      {{ request('status') == 'pending'      ? 'selected' : '' }}>Pending</option>
                <option value="under_review" {{ request('status') == 'under_review' ? 'selected' : '' }}>Under Review</option>
                <option value="resolved"     {{ request('status') == 'resolved'     ? 'selected' : '' }}>Resolved</option>
                <option value="dismissed"    {{ request('status') == 'dismissed'    ? 'selected' : '' }}>Dismissed</option>
            </select>
        </div>
        <div class="form-group">
            <label class="form-label">{{ __('messages.category') }}</label>
            <select name="category" class="form-control">
                <option value="">All Categories</option>
                <option value="harassment"          {{ request('category') == 'harassment'          ? 'selected' : '' }}>Harassment</option>
                <option value="stalking"            {{ request('category') == 'stalking'            ? 'selected' : '' }}>Stalking</option>
                <option value="assault"             {{ request('category') == 'assault'             ? 'selected' : '' }}>Assault</option>
                <option value="unsafe_area"         {{ request('category') == 'unsafe_area'         ? 'selected' : '' }}>Unsafe Area</option>
                <option value="suspicious_activity" {{ request('category') == 'suspicious_activity' ? 'selected' : '' }}>Suspicious Activity</option>
                <option value="other"               {{ request('category') == 'other'               ? 'selected' : '' }}>Other</option>
            </select>
        </div>
        <div class="form-group" style="align-self:flex-end;">
            <button type="submit" class="btn btn-primary">Filter</button>
            <a href="{{ route('incidents.index') }}" class="btn btn-outline" style="margin-left:6px;">Reset</a>
        </div>
    </div>
</form>

<div class="card">
    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Title</th>
                    @if(auth()->user()->isAdmin()) <th>Reported By</th> @endif
                    <th>Category</th>
                    <th>Location</th>
                    <th>Date</th>
                    <th>Status</th>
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
                            <span class="badge badge-dismissed" style="margin-left:4px; font-size:0.7rem;">Anon</span>
                        @endif
                    </td>
                    @if(auth()->user()->isAdmin())
                        <td>{{ $incident->is_anonymous ? '— Anonymous —' : optional($incident->user)->name }}</td>
                    @endif
                    <td>{{ ucfirst(str_replace('_', ' ', $incident->category)) }}</td>
                    <td>{{ $incident->location }}</td>
                    <td>{{ $incident->incident_datetime->format('d M Y') }}</td>
                    <td><span class="badge {{ $incident->statusClass() }}">{{ $incident->statusLabel() }}</span></td>
                    <td style="display:flex; gap:4px; flex-wrap:wrap;">
                        <a href="{{ route('incidents.show', $incident) }}" class="btn btn-info btn-sm">View</a>
                        @if(auth()->user()->isAdmin() || $incident->user_id == auth()->id())
                            <a href="{{ route('incidents.edit', $incident) }}" class="btn btn-warning btn-sm">Edit</a>
                            <form method="POST" action="{{ route('incidents.destroy', $incident) }}"
                                  onsubmit="return confirm('Are you sure?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                            </form>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="{{ auth()->user()->isAdmin() ? 8 : 7 }}" style="text-align:center; color:var(--text-muted); padding:30px;">
                        {{ __('messages.no_records') }}
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="pagination-wrapper">
        {{ $incidents->links() }}
    </div>
</div>
@endsection
