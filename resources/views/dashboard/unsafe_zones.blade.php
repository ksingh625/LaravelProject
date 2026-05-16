@extends('layouts.app')

@section('title', __('messages.unsafe_zones'))

@section('content')
<div class="page-header">
    <h2>⚠️ {{ __('messages.unsafe_zones') }}</h2>
</div>

<div class="alert alert-warning">
    ⚠️ The following locations have the highest number of reported incidents on campus. Stay alert in these areas.
</div>

<div class="card">
    <div class="card-header">
        <span class="card-title">📍 Location-wise Incident Count</span>
        <span style="color:var(--text-muted); font-size:0.85rem;">Sorted by number of reports</span>
    </div>

    @if($unsafeZones->isEmpty())
        <div class="alert alert-info">No incidents reported yet.</div>
    @else
        @php $maxCount = $unsafeZones->max('report_count'); @endphp
        @foreach($unsafeZones as $zone)
        <div class="zone-bar-wrapper" style="margin-bottom:16px;">
            <div class="zone-bar-label">
                <span style="font-weight:600;">📍 {{ $zone->location }}</span>
                <span>
                    <strong style="color:var(--danger);">{{ $zone->report_count }}</strong>
                    {{ Str::plural('incident', $zone->report_count) }}
                </span>
            </div>
            <div class="zone-bar-track" style="height:18px;">
                <div class="zone-bar-fill" style="width: {{ $maxCount ? ($zone->report_count / $maxCount * 100) : 0 }}%;"></div>
            </div>
        </div>
        @endforeach
    @endif
</div>

{{-- Category breakdown per zone --}}
<div class="card">
    <div class="card-header">
        <span class="card-title">📊 Category Breakdown by Zone</span>
    </div>
    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>Location</th>
                    <th>Top Category</th>
                    <th>Count</th>
                </tr>
            </thead>
            <tbody>
                @forelse($categoryByZone as $item)
                <tr>
                    <td><strong>{{ $item->location }}</strong></td>
                    <td>{{ ucfirst(str_replace('_', ' ', $item->category)) }}</td>
                    <td><span class="badge badge-review">{{ $item->cnt }}</span></td>
                </tr>
                @empty
                <tr><td colspan="3" style="text-align:center; color:var(--text-muted);">No data.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
