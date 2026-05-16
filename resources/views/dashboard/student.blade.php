@extends('layouts.app')
@section('title', 'Dashboard')

@section('content')

{{-- ── TOP GRID: Stats | Monthly Chart | Schedule ─────────────── --}}
<div style="display:grid;grid-template-columns:320px 1fr 300px;gap:16px;margin-bottom:16px;">

  {{-- Col 1: 2×2 stat cards --}}
  <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;">
    <div class="card card-accent" style="display:flex;flex-direction:column;justify-content:space-between;min-height:140px;">
      <div style="display:flex;justify-content:space-between;align-items:flex-start;">
        <span style="font-size:.82rem;font-weight:500;max-width:80px;line-height:1.3;">Reports Completed</span>
        <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><path d="M7 17 17 7M17 7H7M17 7v10"/></svg>
      </div>
      <div>
        <div style="font-size:2.6rem;font-weight:700;line-height:1;">{{ $resolvedReports }}</div>
        <div style="font-size:.72rem;margin-top:5px;opacity:.65;">@if($resolvedDiff>=0)+{{ $resolvedDiff }}@else{{ $resolvedDiff }}@endif vs last month</div>
      </div>
    </div>

    <div class="card" style="display:flex;flex-direction:column;justify-content:space-between;min-height:140px;">
      <div style="display:flex;justify-content:space-between;align-items:flex-start;">
        <span style="font-size:.82rem;font-weight:500;color:var(--muted);">Avg Score</span>
        <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24" style="color:var(--muted);"><path d="M7 17 17 7M17 7H7M17 7v10"/></svg>
      </div>
      <div>
        <div style="font-size:1.9rem;font-weight:700;line-height:1;">{{ $avgScore }}%</div>
        <div style="font-size:.7rem;color:var(--muted);margin-top:5px;">@if($scoreDiff>=0)<span style="color:var(--green);">+{{ $scoreDiff }}%</span>@else<span style="color:var(--red);">{{ $scoreDiff }}%</span>@endif vs last month</div>
      </div>
    </div>

    <div class="card" style="display:flex;flex-direction:column;justify-content:space-between;min-height:140px;">
      <div style="display:flex;justify-content:space-between;align-items:flex-start;">
        <span style="font-size:.82rem;font-weight:500;color:var(--muted);">Pending</span>
        <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24" style="color:var(--muted);"><path d="M7 17 17 7M17 7H7M17 7v10"/></svg>
      </div>
      <div>
        <div style="font-size:1.9rem;font-weight:700;line-height:1;">{{ $pendingReports + $underReview }}</div>
        <div style="font-size:.7rem;color:var(--muted);margin-top:5px;">due soon</div>
      </div>
    </div>

    <div class="card" style="display:flex;flex-direction:column;justify-content:space-between;min-height:140px;">
      <div style="display:flex;justify-content:space-between;align-items:flex-start;">
        <span style="font-size:.82rem;font-weight:500;color:var(--muted);">Total Reports</span>
        <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24" style="color:var(--muted);"><path d="M7 17 17 7M17 7H7M17 7v10"/></svg>
      </div>
      <div>
        <div style="font-size:1.9rem;font-weight:700;line-height:1;">{{ $totalReports }}</div>
        <div style="font-size:.7rem;color:var(--muted);margin-top:5px;">@if($totalDiff>=0)<span style="color:var(--green);">+{{ $totalDiff }}</span>@else<span style="color:var(--red);">{{ $totalDiff }}</span>@endif vs last month</div>
      </div>
    </div>
  </div>

  {{-- Col 2: Monthly bar chart --}}
  <div class="card" style="display:flex;flex-direction:column;">
    <div class="card-header">
      <span class="card-title">My Progress</span>
      <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24" style="color:var(--muted);"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
    </div>
    <div style="flex:1;position:relative;min-height:180px;">
      <canvas id="progressChart"></canvas>
    </div>
  </div>

  {{-- Col 3: Schedule / Week calendar --}}
  <div class="card" style="display:flex;flex-direction:column;overflow:hidden;">
    <div class="card-header">
      <span class="card-title">My Schedule</span>
      <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24" style="color:var(--muted);"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
    </div>

    <div class="week-strip">
      @foreach($scheduleDates as $d)
        <div class="week-day">
          <span class="week-day-lbl">{{ strtoupper(substr($d->format('D'),0,1)) }}</span>
          <div class="week-day-num {{ $d->isToday() ? 'today':'' }}">{{ $d->format('j') }}</div>
        </div>
      @endforeach
    </div>

    <div class="activity-list" style="flex:1;">
      @forelse($myIncidents->take(3) as $inc)
        <div class="activity-item">
          <div class="activity-thumb" style="background:var(--accent-dim);color:var(--accent);font-size:.68rem;font-weight:700;">
            {{ strtoupper(substr($inc->category,0,2)) }}
          </div>
          <div class="activity-body">
            <div class="activity-name">{{ Str::limit($inc->title,26) }}</div>
            <div class="activity-sub">{{ ucfirst(str_replace('_',' ',$inc->status)) }}</div>
          </div>
          <div class="activity-time">
            <div class="activity-time-val">{{ $inc->incident_datetime->format('g:i A') }}</div>
            <div class="activity-time-dur">{{ $inc->incident_datetime->format('d M') }}</div>
          </div>
        </div>
      @empty
        <p style="font-size:.82rem;color:var(--muted);text-align:center;padding:16px 0;">No recent activity</p>
      @endforelse
    </div>
  </div>
</div>

{{-- ── WEEKLY BREAKDOWN ──────────────────────────────────────────── --}}
<div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-bottom:16px;">

  {{-- This-week mini bar chart --}}
  <div class="card" style="display:flex;flex-direction:column;">
    <div class="card-header">
      <div>
        <div class="card-title">Cases This Week</div>
        <div style="font-size:.78rem;color:var(--muted);margin-top:3px;">Incidents logged by date of occurrence</div>
      </div>
      <div style="text-align:right;">
        <div style="font-size:1.8rem;font-weight:700;line-height:1;">{{ $casesThisWeek }}</div>
        <div style="font-size:.72rem;margin-top:3px;">
          @if($weekDiff > 0)<span style="color:var(--red);">+{{ $weekDiff }} vs last week</span>
          @elseif($weekDiff < 0)<span style="color:var(--green);">{{ $weekDiff }} vs last week</span>
          @else<span style="color:var(--muted);">Same as last week</span>@endif
        </div>
      </div>
    </div>
    <div style="flex:1;position:relative;min-height:130px;">
      <canvas id="weekChart"></canvas>
    </div>
  </div>

  {{-- Day breakdown grid --}}
  <div class="card">
    <div class="card-header">
      <span class="card-title">Day-by-Day Breakdown</span>
      <span style="font-size:.78rem;color:var(--muted);">{{ now()->format('d M') }} week</span>
    </div>
    <div style="display:flex;flex-direction:column;gap:12px;">
      @foreach($weekData as $wd)
        @php $dayPct = $casesThisWeek > 0 ? round($wd['count']/$casesThisWeek*100) : 0; @endphp
        <div style="display:flex;align-items:center;gap:14px;">
          <div style="width:36px;flex-shrink:0;font-size:.8rem;font-weight:{{ $wd['isToday'] ? '700':'400' }};color:{{ $wd['isToday'] ? 'var(--text)':'var(--muted)' }};">
            {{ $wd['day'] }}
          </div>
          <div style="flex:1;">
            <div class="progress-track" style="height:6px;">
              <div class="progress-fill {{ $wd['isToday'] ? 'accent':'' }}" style="width:{{ $dayPct }}%;background:{{ $wd['isToday'] ? 'var(--accent)':($wd['count']>0 ? 'var(--text)':'var(--border)') }};"></div>
            </div>
          </div>
          <div style="width:20px;text-align:right;font-size:.82rem;font-weight:600;color:{{ $wd['count']>0 ? 'var(--text)':'var(--muted-2)' }};">{{ $wd['count'] }}</div>
          <div style="width:36px;text-align:right;font-size:.72rem;color:var(--muted);">{{ $wd['fullDate'] }}</div>
        </div>
      @endforeach
    </div>
  </div>
</div>

{{-- ── BOTTOM: Incident Reports ───────────────────────────────── --}}
<div style="background:var(--surface);border:1px solid var(--border);border-radius:var(--radius-xl);padding:26px;">
  <div style="display:flex;align-items:center;gap:20px;margin-bottom:20px;flex-wrap:wrap;">
    <span style="font-size:1.05rem;font-weight:500;">My Incident Reports</span>
    <div class="pill-tabs">
      <button class="pill-tab active" onclick="filterCards(event,'all')">All</button>
      <button class="pill-tab" onclick="filterCards(event,'pending')">Pending</button>
      <button class="pill-tab" onclick="filterCards(event,'under_review')">Under Review</button>
      <button class="pill-tab" onclick="filterCards(event,'resolved')">Resolved</button>
    </div>
    <a href="{{ route('incidents.index') }}" style="margin-left:auto;font-size:.82rem;color:var(--muted);">View all</a>
  </div>

  <div class="ic-grid">
    @forelse($myIncidents as $idx => $incident)
      @php
        $pct = $incident->status==='resolved' ? 100 : ($incident->status==='under_review' ? 55 : 10);
        $due = $incident->incident_datetime->addDays(7)->format('M d');
      @endphp
      @if($idx===2)
        {{-- Featured accent card --}}
        <div class="ic-card ic-card-accent" data-status="{{ $incident->status }}">
          <div class="ic-meta">
            <span style="font-size:.78rem;font-weight:500;opacity:.7;">New Report</span>
            <span class="badge" style="background:rgba(0,0,0,.12);color:var(--accent-text);">{{ ucwords(str_replace('_',' ',$incident->status)) }}</span>
          </div>
          <div class="ic-title" style="font-size:1.2rem;color:var(--accent-text);">{{ Str::limit($incident->title,45) }}</div>
          <div class="ic-desc">{{ Str::limit($incident->description,90) }}</div>

          <div style="display:flex;gap:8px;flex-wrap:wrap;margin-bottom:18px;">
            <span class="ic-due" style="background:rgba(0,0,0,.1);border-color:rgba(0,0,0,.1);color:var(--accent-text);">
              <svg width="11" height="11" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
              {{ $incident->incident_datetime->format('d M, g:i A') }}
            </span>
            <span class="ic-due" style="background:rgba(0,0,0,.1);border-color:rgba(0,0,0,.1);color:var(--accent-text);">
              <svg width="11" height="11" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
              {{ $incident->location }}
            </span>
          </div>
          <a href="{{ route('incidents.show', $incident->id) }}" class="btn-more">More details</a>
        </div>
      @else
        <div class="ic-card" data-status="{{ $incident->status }}">
          <div class="ic-meta">
            <span class="ic-due">
              <svg width="11" height="11" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
              {{ $incident->incident_datetime->format('d M Y, g:i A') }}
            </span>
            @php
              $bc = match($incident->status){'pending'=>'badge-pending','under_review'=>'badge-review','resolved'=>'badge-resolved',default=>'badge-dismissed'};
            @endphp
            <span class="badge {{ $bc }}">{{ ucwords(str_replace('_',' ',$incident->status)) }}</span>
          </div>

          <div class="ic-title">{{ Str::limit($incident->title,48) }}</div>
          <div style="display:flex;gap:6px;flex-wrap:wrap;margin-bottom:10px;">
            <span style="font-size:.72rem;color:var(--muted);background:var(--surface-2);padding:3px 8px;border-radius:99px;border:1px solid var(--border);">
              {{ ucfirst(str_replace('_',' ',$incident->category)) }}
            </span>
            <span style="font-size:.72rem;color:var(--muted);background:var(--surface-2);padding:3px 8px;border-radius:99px;border:1px solid var(--border);">
              {{ $incident->location }}
            </span>
          </div>
          <div class="ic-desc">{{ Str::limit($incident->description,80) }}</div>

          <div style="margin-top:auto;">
            <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:7px;">
              <span class="ic-progress-label">Progress</span>
              <span class="ic-progress-val">{{ $pct }}%</span>
            </div>
            <div class="progress-track">
              <div class="progress-fill" style="width:{{ $pct }}%"></div>
            </div>
          </div>
        </div>
      @endif
    @empty
      <div style="grid-column:1/-1;text-align:center;padding:48px;border:1px dashed var(--border);border-radius:var(--radius-lg);">
        <p style="color:var(--muted);margin-bottom:16px;">No incident reports yet.</p>
        <a href="{{ route('incidents.create') }}" class="btn btn-primary">Report an Incident</a>
      </div>
    @endforelse
  </div>
</div>

@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', () => {

  /* ── Monthly chart ─────────────────────────────── */
  const monthly = @json($chartData);
  const maxM = Math.max(...monthly.map(d=>d.count), 1);
  new Chart(document.getElementById('progressChart'), {
    type:'bar',
    data:{
      labels: monthly.map(d=>d.month),
      datasets:[{
        data: monthly.map(d=>d.count),
        backgroundColor: monthly.map(d => d.count/maxM > 0.5 ? '#eaddff' : '#2e2f33'),
        borderRadius:99, barThickness:9,
      }]
    },
    options:{
      responsive:true, maintainAspectRatio:false,
      plugins:{
        legend:{display:false},
        tooltip:{
          backgroundColor:'#fff', titleColor:'#131316', bodyColor:'#6b6c75',
          padding:12, cornerRadius:8, displayColors:false,
          callbacks:{
            title: ctx => monthly[ctx[0].dataIndex].fullMonth,
            label: ctx => `Incidents: ${ctx.raw}`
          }
        }
      },
      scales:{
        x:{grid:{display:false},border:{display:false},ticks:{color:'#6b6c75',font:{family:'Inter',size:11}}},
        y:{grid:{display:false},border:{display:false},ticks:{color:'#6b6c75',font:{family:'Inter'},stepSize:1},beginAtZero:true}
      }
    }
  });

  /* ── Weekly chart ──────────────────────────────── */
  const weekly = @json($weekData);
  const maxW = Math.max(...weekly.map(d=>d.count), 1);
  new Chart(document.getElementById('weekChart'), {
    type:'bar',
    data:{
      labels: weekly.map(d=>d.day),
      datasets:[{
        data: weekly.map(d=>d.count),
        backgroundColor: weekly.map(d => d.isToday ? '#eaddff' : (d.count>0 ? '#f0f0f0' : '#2e2f33')),
        borderRadius:99, barThickness:20,
      }]
    },
    options:{
      responsive:true, maintainAspectRatio:false,
      plugins:{
        legend:{display:false},
        tooltip:{
          backgroundColor:'#fff', titleColor:'#131316', bodyColor:'#6b6c75',
          padding:10, cornerRadius:8, displayColors:false,
          callbacks:{
            title: ctx => weekly[ctx[0].dataIndex].fullDate,
            label: ctx => `${ctx.raw} case${ctx.raw!==1?'s':''}`
          }
        }
      },
      scales:{
        x:{grid:{display:false},border:{display:false},ticks:{color:'#6b6c75',font:{family:'Inter',size:11}}},
        y:{display:false,beginAtZero:true}
      }
    }
  });

  /* ── Pill tab filter ───────────────────────────── */
  window.filterCards = (e, status) => {
    document.querySelectorAll('.pill-tab').forEach(t=>t.classList.remove('active'));
    e.target.classList.add('active');
    document.querySelectorAll('.ic-card,[class*="ic-card-"]').forEach(card=>{
      const s = card.dataset.status || '';
      card.style.display = (status==='all' || s===status) ? '' : 'none';
    });
  };
});
</script>
@endpush
