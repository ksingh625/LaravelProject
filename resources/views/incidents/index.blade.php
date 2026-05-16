@extends('layouts.app')
@section('title', 'Incident Reports')

@section('content')

<div class="page-header">
  <div>
    <div class="page-title">{{ auth()->user()->isAdmin() ? 'All Incident Reports' : 'My Reports' }}</div>
    <div class="page-subtitle">{{ auth()->user()->isAdmin() ? 'Manage all campus safety reports' : 'Track and manage your submitted reports' }}</div>
  </div>
  @if(!auth()->user()->isAdmin())
    <a href="{{ route('incidents.create') }}" class="btn btn-primary">
      <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
      Report Incident
    </a>
  @endif
</div>

{{-- ── Filter bar ── --}}
<form method="GET" action="{{ route('incidents.index') }}">
  <div class="card" style="display:flex;gap:14px;align-items:flex-end;flex-wrap:wrap;margin-bottom:20px;padding:20px;">
    <div class="form-group" style="margin:0;flex:2;min-width:200px;">
      <label class="form-label">Search</label>
      <input type="text" name="search" class="form-control" placeholder="Title or location…" value="{{ request('search') }}">
    </div>
    <div class="form-group" style="margin:0;flex:1;min-width:150px;">
      <label class="form-label">Status</label>
      <div class="select-wrap">
        <select name="status" class="form-control">
          <option value="">All Statuses</option>
          <option value="pending"      {{ request('status')=='pending'      ?'selected':'' }}>Pending</option>
          <option value="under_review" {{ request('status')=='under_review' ?'selected':'' }}>Under Review</option>
          <option value="resolved"     {{ request('status')=='resolved'     ?'selected':'' }}>Resolved</option>
          <option value="dismissed"    {{ request('status')=='dismissed'    ?'selected':'' }}>Dismissed</option>
        </select>
      </div>
    </div>
    <div class="form-group" style="margin:0;flex:1;min-width:160px;">
      <label class="form-label">Category</label>
      <div class="select-wrap">
        <select name="category" class="form-control">
          <option value="">All Categories</option>
          <option value="harassment"          {{ request('category')=='harassment'          ?'selected':'' }}>Harassment</option>
          <option value="stalking"            {{ request('category')=='stalking'            ?'selected':'' }}>Stalking</option>
          <option value="assault"             {{ request('category')=='assault'             ?'selected':'' }}>Assault</option>
          <option value="unsafe_area"         {{ request('category')=='unsafe_area'         ?'selected':'' }}>Unsafe Area</option>
          <option value="suspicious_activity" {{ request('category')=='suspicious_activity' ?'selected':'' }}>Suspicious Activity</option>
          <option value="other"               {{ request('category')=='other'               ?'selected':'' }}>Other</option>
        </select>
      </div>
    </div>
    <div style="display:flex;gap:8px;flex-shrink:0;">
      <button type="submit" class="btn btn-primary">Filter</button>
      <a href="{{ route('incidents.index') }}" class="btn btn-ghost">Reset</a>
    </div>
  </div>
</form>

{{-- ── Table ── --}}
<div class="table-wrap">
  <table>
    <thead>
      <tr>
        <th>#</th>
        <th>Title</th>
        @if(auth()->user()->isAdmin())<th>Reporter</th>@endif
        <th>Category</th>
        <th>Location</th>
        <th>Date</th>
        <th>Status</th>
        <th>Actions</th>
      </tr>
    </thead>
    <tbody>
      @forelse($incidents as $incident)
        @php
          $badgeClass = match($incident->status) {
            'pending'      => 'badge-pending',
            'under_review' => 'badge-review',
            'resolved'     => 'badge-resolved',
            'dismissed'    => 'badge-dismissed',
            default        => 'badge-dismissed',
          };
        @endphp
        <tr>
          <td style="color:var(--muted);font-size:.8rem;">#{{ $incident->id }}</td>
          <td>
            <div style="font-weight:500;font-size:.9rem;">{{ Str::limit($incident->title, 45) }}</div>
            @if($incident->is_anonymous)<span class="badge badge-dismissed" style="margin-top:4px;">Anonymous</span>@endif
          </td>
          @if(auth()->user()->isAdmin())
            <td style="font-size:.85rem;color:var(--muted);">{{ $incident->is_anonymous ? '— Anonymous —' : optional($incident->user)->name }}</td>
          @endif
          <td><span style="font-size:.82rem;color:var(--muted);">{{ ucfirst(str_replace('_',' ',$incident->category)) }}</span></td>
          <td style="font-size:.82rem;">{{ $incident->location }}</td>
          <td style="font-size:.82rem;color:var(--muted);">{{ $incident->incident_datetime->format('d M Y') }}</td>
          <td><span class="badge {{ $badgeClass }}">{{ $incident->statusLabel() }}</span></td>
          <td>
            <div style="display:flex;gap:8px;align-items:center;flex-wrap:wrap;">
              <a href="{{ route('incidents.show', $incident) }}" class="btn btn-ghost btn-sm">View</a>
              @if(auth()->user()->isAdmin() || $incident->user_id == auth()->id())
                <a href="{{ route('incidents.edit', $incident) }}" class="btn btn-ghost btn-sm">Edit</a>
                <form method="POST" action="{{ route('incidents.destroy', $incident) }}" onsubmit="return confirm('Delete this report permanently?')">
                  @csrf @method('DELETE')
                  <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                </form>
              @endif
            </div>
          </td>
        </tr>
      @empty
        <tr><td colspan="{{ auth()->user()->isAdmin() ? 8 : 7 }}" style="text-align:center;padding:40px;color:var(--muted);">No records found.</td></tr>
      @endforelse
    </tbody>
  </table>
</div>

{{-- Pagination --}}
@if($incidents->hasPages())
  <div class="pagination-wrap">
    {!! $incidents->links('vendor.pagination.simple-default') !!}
  </div>
@endif

@endsection
