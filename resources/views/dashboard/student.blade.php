@extends('layouts.app')

@section('title', __('messages.dashboard'))

@section('content')
<div class="page-header">
    <h2>👋 {{ __('messages.welcome') }}, {{ auth()->user()->name }}!</h2>
    <a href="{{ route('incidents.create') }}" class="btn btn-accent">➕ {{ __('messages.report_incident') }}</a>
</div>

{{-- Stats Cards --}}
<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-num">{{ $totalReports }}</div>
        <div class="stat-label">Total Reports</div>
    </div>
    <div class="stat-card">
        <div class="stat-num" style="color:var(--warning);">{{ $pendingReports }}</div>
        <div class="stat-label">Pending</div>
    </div>
    <div class="stat-card">
        <div class="stat-num" style="color:var(--success);">{{ $resolvedReports }}</div>
        <div class="stat-label">Resolved</div>
    </div>
</div>

{{-- Recent Incidents --}}
<div class="card">
    <div class="card-header">
        <span class="card-title">📋 My Recent Reports</span>
        <a href="{{ route('incidents.index') }}" class="btn btn-outline btn-sm">View All</a>
    </div>

    @if($myIncidents->isEmpty())
        <div class="alert alert-info" style="margin-bottom:0;">
            You haven't reported any incidents yet. <a href="{{ route('incidents.create') }}">Report one now →</a>
        </div>
    @else
        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>Title</th>
                        <th>Category</th>
                        <th>Location</th>
                        <th>Date</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($myIncidents as $incident)
                    <tr>
                        <td><strong>{{ $incident->title }}</strong></td>
                        <td>{{ ucfirst(str_replace('_', ' ', $incident->category)) }}</td>
                        <td>{{ $incident->location }}</td>
                        <td>{{ $incident->incident_datetime->format('d M Y, h:i A') }}</td>
                        <td><span class="badge {{ $incident->statusClass() }}">{{ $incident->statusLabel() }}</span></td>
                        <td>
                            <a href="{{ route('incidents.show', $incident) }}" class="btn btn-info btn-sm">View</a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>

{{-- Category Distribution --}}
@if($categoryCounts->isNotEmpty())
<div class="card">
    <div class="card-header">
        <span class="card-title">📊 Incidents by Category (Campus-wide)</span>
    </div>
    @php $maxCount = $categoryCounts->max('total'); @endphp
    @foreach($categoryCounts as $cat)
    <div class="zone-bar-wrapper">
        <div class="zone-bar-label">
            <span>{{ ucfirst(str_replace('_', ' ', $cat->category)) }}</span>
            <span><strong>{{ $cat->total }}</strong></span>
        </div>
        <div class="zone-bar-track">
            <div class="zone-bar-fill" style="width: {{ $maxCount ? ($cat->total / $maxCount * 100) : 0 }}%;"></div>
        </div>
    </div>
    @endforeach
</div>
@endif
@endsection
