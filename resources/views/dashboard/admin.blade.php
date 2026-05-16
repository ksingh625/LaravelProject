@extends('layouts.app')
@section('title', 'Admin Dashboard')

@section('content')

{{-- ── TOP STAT ROW ─────────────────────────────────────────── --}}
<div style="display:grid;grid-template-columns:repeat(5,1fr);gap:14px;margin-bottom:18px;">
  @php
    $topStats = [
      ['label'=>'Total Incidents',    'val'=>$totalIncidents,   'color'=>'var(--accent)',  'diff'=>null],
      ['label'=>'This Month',         'val'=>$thisMonthTotal,   'color'=>'var(--text)',    'diff'=>$monthDiff],
      ['label'=>'Pending Action',     'val'=>$pendingCount,     'color'=>'var(--yellow)',  'diff'=>null],
      ['label'=>'Under Review',       'val'=>$underReviewCount, 'color'=>'var(--blue)',    'diff'=>null],
      ['label'=>'Resolved Cases',     'val'=>$resolvedCount,    'color'=>'var(--green)',   'diff'=>null],
    ];
  @endphp
  @foreach($topStats as $s)
    <div class="card" style="display:flex;flex-direction:column;gap:10px;">
      <div style="font-size:.8rem;font-weight:500;color:var(--muted);">{{ $s['label'] }}</div>
      <div style="font-size:2rem;font-weight:700;color:{{ $s['color'] }};line-height:1;">{{ $s['val'] }}</div>
      @if($s['diff'] !== null)
        <div style="font-size:.7rem;">
          @if($s['diff'] > 0)<span style="color:var(--red);">+{{ $s['diff'] }} vs last month</span>
          @elseif($s['diff'] < 0)<span style="color:var(--green);">{{ $s['diff'] }} vs last month</span>
          @else<span style="color:var(--muted);">Same as last month</span>@endif
        </div>
      @endif
    </div>
  @endforeach
</div>

{{-- ── ROW 2: Monthly Trend | Category Breakdown ───────────── --}}
<div style="display:grid;grid-template-columns:1fr 380px;gap:16px;margin-bottom:16px;">

  {{-- Monthly trend bar chart --}}
  <div class="card" style="display:flex;flex-direction:column;">
    <div class="card-header">
      <div>
        <div class="card-title">Incident Trend</div>
        <div style="font-size:.75rem;color:var(--muted);">Total vs resolved — 12 months</div>
      </div>
      <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" style="color:var(--muted);"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
    </div>
    <div style="flex:1;position:relative;min-height:200px;">
      <canvas id="trendChart"></canvas>
    </div>
  </div>

  {{-- Category breakdown donut --}}
  <div class="card" style="display:flex;flex-direction:column;">
    <div class="card-header">
      <div class="card-title">By Category</div>
    </div>
    <div style="position:relative;height:160px;margin-bottom:12px;">
      <canvas id="categoryChart"></canvas>
    </div>
    <div style="display:flex;flex-direction:column;gap:8px;">
      @php
        $catColors = ['harassment'=>'#f87171','stalking'=>'#fb923c','assault'=>'#facc15','unsafe_area'=>'#4ade80','suspicious_activity'=>'#60a5fa','other'=>'#a78bfa'];
      @endphp
      @foreach($categoryData as $cat)
        <div style="display:flex;align-items:center;gap:8px;font-size:.8rem;">
          <div style="width:10px;height:10px;border-radius:50%;background:{{ $catColors[$cat->category] ?? '#9b9ba3' }};flex-shrink:0;"></div>
          <span style="flex:1;color:var(--muted);">{{ ucfirst(str_replace('_',' ',$cat->category)) }}</span>
          <span style="font-weight:600;">{{ $cat->count }}</span>
        </div>
      @endforeach
    </div>
  </div>
</div>

{{-- ── ROW 3: Weekly Activity | Status Distribution | Top Zones ── --}}
<div style="display:grid;grid-template-columns:1fr 1fr 1fr;gap:16px;margin-bottom:16px;">

  {{-- Weekly bar chart --}}
  <div class="card" style="display:flex;flex-direction:column;">
    <div class="card-header">
      <div class="card-title">This Week</div>
      <span style="font-size:.78rem;color:var(--muted);">Campus-wide</span>
    </div>
    <div style="flex:1;position:relative;min-height:140px;">
      <canvas id="weekChart"></canvas>
    </div>
  </div>

  {{-- Status distribution --}}
  <div class="card">
    <div class="card-header">
      <div class="card-title">Status Breakdown</div>
    </div>
    <div style="display:flex;flex-direction:column;gap:14px;">
      @php
        $statusColors = ['pending'=>'var(--yellow)','under_review'=>'var(--blue)','resolved'=>'var(--green)','dismissed'=>'var(--muted)'];
        $statusBgs    = ['pending'=>'var(--yellow-dim)','under_review'=>'var(--blue-dim)','resolved'=>'var(--green-dim)','dismissed'=>'var(--surface-2)'];
        $maxStatus    = max(max(array_column($statusData,'count')), 1);
      @endphp
      @foreach($statusData as $s)
        @php $pct = $maxStatus > 0 ? round($s['count']/$maxStatus*100) : 0; @endphp
        <div>
          <div style="display:flex;justify-content:space-between;font-size:.82rem;margin-bottom:5px;">
            <span style="color:var(--muted);">{{ $s['label'] }}</span>
            <span style="font-weight:600;">{{ $s['count'] }}</span>
          </div>
          <div class="progress-track" style="height:6px;">
            <div class="progress-fill" style="width:{{ $pct }}%;background:{{ $statusColors[$s['key']] }};"></div>
          </div>
        </div>
      @endforeach
    </div>
  </div>

  {{-- Top unsafe locations --}}
  <div class="card">
    <div class="card-header">
      <div class="card-title">Top Locations</div>
    </div>
    @php $maxLoc = $topLocations->max('count') ?: 1; @endphp
    <div style="display:flex;flex-direction:column;gap:14px;">
      @forelse($topLocations as $i => $loc)
        @php $pct = round($loc->count/$maxLoc*100); @endphp
        <div>
          <div style="display:flex;justify-content:space-between;font-size:.82rem;margin-bottom:5px;">
            <span style="color:var(--muted);">{{ Str::limit($loc->location,22) }}</span>
            <span style="font-weight:600;">{{ $loc->count }}</span>
          </div>
          <div class="progress-track" style="height:6px;">
            <div class="progress-fill" style="width:{{ $pct }}%;background:{{ $pct>70 ? 'var(--red)' : ($pct>40 ? 'var(--yellow)' : 'var(--green)') }};"></div>
          </div>
        </div>
      @empty
        <p style="font-size:.82rem;color:var(--muted);">No data yet.</p>
      @endforelse
    </div>
  </div>
</div>

{{-- ── RECENT INCIDENTS TABLE ─────────────────────────────────── --}}
<div class="card" style="padding:0;overflow:hidden;">
  <div style="display:flex;align-items:center;justify-content:space-between;padding:20px 24px;border-bottom:1px solid var(--border);">
    <span class="card-title">Recent Incident Reports</span>
    <a href="{{ route('incidents.index') }}" class="btn btn-ghost btn-sm">View All</a>
  </div>
  <div class="table-wrap" style="border:none;border-radius:0;">
    <table>
      <thead>
        <tr>
          <th>#</th><th>Title</th><th>Reporter</th><th>Category</th><th>Location</th><th>Date</th><th>Status</th><th>Actions</th>
        </tr>
      </thead>
      <tbody>
        @forelse($incidents as $inc)
          @php $bc = match($inc->status){'pending'=>'badge-pending','under_review'=>'badge-review','resolved'=>'badge-resolved',default=>'badge-dismissed'}; @endphp
          <tr>
            <td style="color:var(--muted);font-size:.8rem;">#{{ $inc->id }}</td>
            <td><div style="font-weight:500;font-size:.88rem;">{{ Str::limit($inc->title,38) }}</div>
              @if($inc->is_anonymous)<span class="badge badge-dismissed" style="font-size:.65rem;margin-top:3px;">Anon</span>@endif</td>
            <td style="font-size:.82rem;color:var(--muted);">{{ $inc->is_anonymous ? '— Anon —' : optional($inc->user)->name }}</td>
            <td style="font-size:.8rem;color:var(--muted);">{{ ucfirst(str_replace('_',' ',$inc->category)) }}</td>
            <td style="font-size:.8rem;">{{ $inc->location }}</td>
            <td style="font-size:.8rem;color:var(--muted);">{{ $inc->incident_datetime->format('d M Y') }}</td>
            <td>
              <form method="POST" action="{{ route('admin.incidents.status', $inc) }}" id="sf-{{ $inc->id }}">
                @csrf @method('PATCH')
                <div class="select-wrap" style="min-width:120px;">
                  <select name="status" class="form-control" style="font-size:.78rem;padding:5px 30px 5px 10px;"
                          onchange="document.getElementById('sf-{{ $inc->id }}').submit()">
                    @foreach(['pending'=>'Pending','under_review'=>'Under Review','resolved'=>'Resolved','dismissed'=>'Dismissed'] as $v=>$l)
                      <option value="{{ $v }}" {{ $inc->status==$v?'selected':'' }}>{{ $l }}</option>
                    @endforeach
                  </select>
                </div>
              </form>
            </td>
            <td>
              <div style="display:flex;gap:6px;">
                <a href="{{ route('incidents.show', $inc) }}" class="btn btn-ghost btn-sm">View</a>
                <form method="POST" action="{{ route('incidents.destroy', $inc) }}" onsubmit="return confirm('Delete?')">
                  @csrf @method('DELETE')
                  <button class="btn btn-danger btn-sm">Delete</button>
                </form>
              </div>
            </td>
          </tr>
        @empty
          <tr><td colspan="8" style="text-align:center;padding:32px;color:var(--muted);">No records found.</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
  @if($incidents->hasPages())
    <div style="padding:16px 24px;border-top:1px solid var(--border);">
      <div class="pagination-wrap">{{ $incidents->links() }}</div>
    </div>
  @endif
</div>

@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', () => {
  const trend  = @json($monthlyTrend);
  const cats   = @json($categoryData);
  const weekly = @json($adminWeekData);

  /* ── Monthly trend: grouped bar ─────────────────────── */
  new Chart(document.getElementById('trendChart'), {
    type: 'bar',
    data: {
      labels: trend.map(d => d.month),
      datasets: [
        { label: 'Total',    data: trend.map(d=>d.total),    backgroundColor:'#2e2f33', borderRadius:6, barThickness:10 },
        { label: 'Resolved', data: trend.map(d=>d.resolved), backgroundColor:'#eaddff', borderRadius:6, barThickness:10 },
      ]
    },
    options: {
      responsive:true, maintainAspectRatio:false,
      plugins: {
        legend: { display:true, position:'top', labels:{ color:'#9b9ba3', font:{family:'Inter',size:11}, boxWidth:10 } },
        tooltip: { backgroundColor:'#fff', titleColor:'#131316', bodyColor:'#6b6c75', padding:10, cornerRadius:8 }
      },
      scales: {
        x: { grid:{display:false}, border:{display:false}, ticks:{color:'#6b6c75',font:{family:'Inter',size:11}} },
        y: { grid:{display:false}, border:{display:false}, ticks:{color:'#6b6c75',font:{family:'Inter'},stepSize:1}, beginAtZero:true }
      }
    }
  });

  /* ── Category donut ─────────────────────────────────── */
  const catColors = {'harassment':'#f87171','stalking':'#fb923c','assault':'#facc15','unsafe_area':'#4ade80','suspicious_activity':'#60a5fa','other':'#a78bfa'};
  new Chart(document.getElementById('categoryChart'), {
    type: 'doughnut',
    data: {
      labels: cats.map(c => c.category.replace('_',' ')),
      datasets: [{ data: cats.map(c=>c.count), backgroundColor: cats.map(c=>catColors[c.category]||'#9b9ba3'), borderWidth:2, borderColor:'#1d1e22', hoverOffset:4 }]
    },
    options: {
      responsive:true, maintainAspectRatio:false, cutout:'68%',
      plugins: { legend:{display:false}, tooltip:{ backgroundColor:'#fff', titleColor:'#131316', bodyColor:'#6b6c75', padding:10, cornerRadius:8 } }
    }
  });

  /* ── Weekly bar ─────────────────────────────────────── */
  new Chart(document.getElementById('weekChart'), {
    type: 'bar',
    data: {
      labels: weekly.map(d=>d.day),
      datasets: [{ data: weekly.map(d=>d.count), backgroundColor: weekly.map(d=>d.isToday?'#eaddff':(d.count>0?'#f0f0f0':'#2e2f33')), borderRadius:99, barThickness:18 }]
    },
    options: {
      responsive:true, maintainAspectRatio:false,
      plugins: { legend:{display:false}, tooltip:{ backgroundColor:'#fff', titleColor:'#131316', bodyColor:'#6b6c75', padding:10, cornerRadius:8, displayColors:false,
        callbacks:{ title:ctx=>weekly[ctx[0].dataIndex].fullDate, label:ctx=>`${ctx.raw} case${ctx.raw!==1?'s':''}` }
      }},
      scales: { x:{grid:{display:false},border:{display:false},ticks:{color:'#6b6c75',font:{family:'Inter',size:11}}}, y:{display:false,beginAtZero:true} }
    }
  });
});
</script>
@endpush
