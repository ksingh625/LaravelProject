@extends('layouts.app')
@section('title', 'Unsafe Zones')

@section('content')

<div class="page-header">
  <div>
    <div class="page-title">Unsafe Zone Monitor</div>
    <div class="page-subtitle">Location-based risk assessment from all campus reports</div>
  </div>
</div>

<div class="zone-grid">
  {{-- Chart --}}
  <div class="card" style="display:flex;flex-direction:column;">
    <div class="card-header">
      <span class="card-title">Location Risk Map</span>
    </div>
    <div style="flex:1;position:relative;min-height:320px;">
      <canvas id="zoneChart"></canvas>
    </div>
  </div>

  {{-- Bars list --}}
  <div class="card">
    <div class="card-header">
      <span class="card-title">Critical Zones Overview</span>
    </div>

    @php $max = $unsafeZones->max('report_count') ?: 1; @endphp
    @forelse($unsafeZones as $zone)
      @php
        $pct      = round($zone->report_count / $max * 100);
        $risk     = $pct > 70 ? 'High' : ($pct > 30 ? 'Medium' : 'Low');
        $barClass = $pct > 70 ? 'zone-bar-high' : ($pct > 30 ? 'zone-bar-medium' : 'zone-bar-low');
        $primary  = $categoryByZone->where('location', $zone->location)->first();
      @endphp
      <div class="zone-bar-row">
        <div class="zone-bar-top">
          <div>
            <span style="font-weight:500;font-size:.9rem;">{{ $zone->location }}</span>
            <span class="badge badge-{{ $pct>70 ? 'danger' : ($pct>30 ? 'warning' : 'resolved') }}" style="margin-left:8px;">{{ $risk }} Risk</span>
          </div>
          <span style="font-size:.85rem;font-weight:600;">{{ $zone->report_count }} reports</span>
        </div>
        <div class="zone-bar-track">
          <div class="zone-bar-fill {{ $barClass }}" style="width:{{ $pct }}%"></div>
        </div>
        @if($primary)
          <div style="font-size:.75rem;color:var(--muted);margin-top:4px;">Primary concern: {{ ucfirst(str_replace('_',' ',$primary->category)) }}</div>
        @endif
      </div>
    @empty
      <p style="color:var(--muted);text-align:center;padding:32px 0;">No incident data available.</p>
    @endforelse
  </div>
</div>

{{-- Detail table --}}
<div class="table-wrap" style="margin-top:20px;">
  <table>
    <thead>
      <tr>
        <th>Location</th>
        <th>Risk Level</th>
        <th>Total Incidents</th>
        <th>Primary Concern</th>
      </tr>
    </thead>
    <tbody>
      @forelse($unsafeZones as $zone)
        @php
          $pct     = round($zone->report_count / $max * 100);
          $risk    = $pct > 70 ? 'High' : ($pct > 30 ? 'Medium' : 'Low');
          $bc      = $pct > 70 ? 'badge-danger' : ($pct > 30 ? 'badge-warning' : 'badge-resolved');
          $primary = $categoryByZone->where('location', $zone->location)->first();
        @endphp
        <tr>
          <td style="font-weight:500;">{{ $zone->location }}</td>
          <td><span class="badge {{ $bc }}">{{ $risk }} Risk</span></td>
          <td style="font-weight:600;">{{ $zone->report_count }}</td>
          <td style="color:var(--muted);font-size:.85rem;">{{ $primary ? ucfirst(str_replace('_',' ',$primary->category)) : '—' }}</td>
        </tr>
      @empty
        <tr><td colspan="4" style="text-align:center;padding:32px;color:var(--muted);">No data available.</td></tr>
      @endforelse
    </tbody>
  </table>
</div>

@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', () => {
  const raw  = @json($unsafeZones);
  const top  = raw.slice(0, 8);
  const maxV = Math.max(...top.map(d => d.report_count), 1);

  new Chart(document.getElementById('zoneChart'), {
    type: 'polarArea',
    data: {
      labels: top.map(d => d.location),
      datasets: [{
        data: top.map(d => d.report_count),
        backgroundColor: top.map(d => {
          const r = d.report_count / maxV;
          return r > 0.7 ? 'rgba(248,113,113,.55)' : r > 0.3 ? 'rgba(250,204,21,.55)' : 'rgba(74,222,128,.55)';
        }),
        borderWidth: 1,
        borderColor: '#2e2f33',
      }]
    },
    options: {
      responsive: true, maintainAspectRatio: false,
      plugins: {
        legend: { position:'right', labels:{ color:'#9b9ba3', font:{ family:'Inter', size:11 }, boxWidth:12 } }
      },
      scales: { r: { ticks:{ display:false }, grid:{ color:'#2e2f33' } } }
    }
  });
});
</script>
@endpush
