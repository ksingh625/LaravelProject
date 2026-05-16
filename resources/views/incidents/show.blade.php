@extends('layouts.app')
@section('title', Str::limit($incident->title, 30))

@section('content')

<div class="page-header">
  <div>
    <div class="page-title">Incident Details</div>
    <div class="page-subtitle">Report #{{ $incident->id }} — submitted {{ $incident->created_at->format('d M Y') }}</div>
  </div>
  <div style="display:flex;gap:10px;flex-wrap:wrap;">
    @if(auth()->user()->isAdmin() || $incident->user_id == auth()->id())
      <a href="{{ route('incidents.edit', $incident) }}" class="btn btn-ghost">
        <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
        Edit
      </a>
      <form method="POST" action="{{ route('incidents.destroy', $incident) }}" onsubmit="return confirm('Delete this report permanently?')">
        @csrf @method('DELETE')
        <button type="submit" class="btn btn-danger">
          <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/><path d="M10 11v6"/><path d="M14 11v6"/><path d="M9 6V4a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v2"/></svg>
          Delete
        </button>
      </form>
    @endif
    <a href="{{ route('incidents.index') }}" class="btn btn-ghost">
      <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><path d="m15 18-6-6 6-6"/></svg>
      Back
    </a>
  </div>
</div>

<div style="display:grid;grid-template-columns:1fr 320px;gap:20px;max-width:1100px;align-items:start;">

  {{-- ── Main detail card ── --}}
  <div class="card">
    {{-- Header --}}
    <div style="margin-bottom:24px;">
      <div style="display:flex;gap:10px;flex-wrap:wrap;margin-bottom:12px;">
        @php
          $badgeClass = match($incident->status) {
            'pending'      => 'badge-pending',
            'under_review' => 'badge-review',
            'resolved'     => 'badge-resolved',
            'dismissed'    => 'badge-dismissed',
            default        => 'badge-dismissed',
          };
        @endphp
        <span class="badge {{ $badgeClass }}">{{ $incident->statusLabel() }}</span>
        <span class="badge badge-accent">{{ ucfirst(str_replace('_',' ',$incident->category)) }}</span>
        @if($incident->is_anonymous)<span class="badge badge-dismissed">Anonymous</span>@endif
      </div>
      <h1 style="font-size:1.5rem;font-weight:600;line-height:1.3;">{{ $incident->title }}</h1>
    </div>

    {{-- Meta grid --}}
    <div style="display:grid;grid-template-columns:1fr 1fr;gap:0;border:1px solid var(--border);border-radius:var(--radius-sm);margin-bottom:24px;overflow:hidden;">
      @php
        $fields = [
          ['icon' => '<path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/>', 'label' => 'Location',   'value' => $incident->location],
          ['icon' => '<circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/>', 'label' => 'Incident Time', 'value' => $incident->incident_datetime->format('d M Y, g:i A')],
          ['icon' => '<path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/>', 'label' => 'Reported By', 'value' => $incident->is_anonymous ? '— Anonymous Reporter —' : optional($incident->user)->name],
          ['icon' => '<line x1="8" y1="6" x2="21" y2="6"/><line x1="8" y1="12" x2="21" y2="12"/><line x1="8" y1="18" x2="21" y2="18"/><line x1="3" y1="6" x2="3.01" y2="6"/><line x1="3" y1="12" x2="3.01" y2="12"/><line x1="3" y1="18" x2="3.01" y2="18"/>', 'label' => 'Category', 'value' => ucfirst(str_replace('_',' ',$incident->category))],
        ];
      @endphp
      @foreach($fields as $i => $f)
        <div style="padding:18px 20px;{{ $i % 2 === 0 && $i < count($fields)-1 ? 'border-right:1px solid var(--border);':'' }}{{ $i < count($fields)-2 ? 'border-bottom:1px solid var(--border);':'' }}">
          <div style="display:flex;align-items:center;gap:8px;margin-bottom:6px;color:var(--muted);">
            <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">{!! $f['icon'] !!}</svg>
            <span style="font-size:.75rem;font-weight:500;text-transform:uppercase;letter-spacing:.05em;">{{ $f['label'] }}</span>
          </div>
          <div style="font-size:.9rem;font-weight:500;">{{ $f['value'] }}</div>
        </div>
      @endforeach
    </div>

    {{-- Description --}}
    <div style="margin-bottom:24px;">
      <div style="font-size:.75rem;font-weight:500;text-transform:uppercase;letter-spacing:.05em;color:var(--muted);margin-bottom:10px;">Description</div>
      <div style="font-size:.9rem;line-height:1.75;color:var(--text);background:var(--surface-2);padding:16px;border-radius:var(--radius-sm);border:1px solid var(--border);">{{ $incident->description }}</div>
    </div>

    {{-- Evidence image --}}
    @if($incident->image)
      <div>
        <div style="font-size:.75rem;font-weight:500;text-transform:uppercase;letter-spacing:.05em;color:var(--muted);margin-bottom:10px;">Evidence</div>
        <img src="{{ asset('storage/'.$incident->image) }}" alt="Evidence" style="max-width:100%;border-radius:var(--radius-sm);border:1px solid var(--border);">
      </div>
    @endif
  </div>

  {{-- ── Sidebar: status update (admin) ── --}}
  <div style="display:flex;flex-direction:column;gap:16px;">
    @if(auth()->user()->isAdmin())
      <div class="card">
        <div class="card-title" style="margin-bottom:16px;">Update Status</div>
        <form method="POST" action="{{ route('admin.incidents.status', $incident) }}">
          @csrf @method('PATCH')
          <div class="form-group">
            <div class="select-wrap">
              <select name="status" class="form-control">
                @foreach(['pending'=>'Pending','under_review'=>'Under Review','resolved'=>'Resolved','dismissed'=>'Dismissed'] as $val=>$lbl)
                  <option value="{{ $val }}" {{ $incident->status==$val?'selected':'' }}>{{ $lbl }}</option>
                @endforeach
              </select>
            </div>
          </div>
          <button type="submit" class="btn btn-primary" style="width:100%;">Update</button>
        </form>
      </div>
    @endif

    {{-- Timeline card --}}
    <div class="card">
      <div class="card-title" style="margin-bottom:16px;">Timeline</div>
      <div style="display:flex;flex-direction:column;gap:16px;">
        @php
          $steps = [
            ['label'=>'Report Submitted','done'=>true,'date'=>$incident->created_at->format('d M Y')],
            ['label'=>'Under Review','done'=>in_array($incident->status,['under_review','resolved']),'date'=>''],
            ['label'=>'Resolved','done'=>$incident->status==='resolved','date'=>$incident->status==='resolved'?$incident->updated_at->format('d M Y'):''],
          ];
        @endphp
        @foreach($steps as $step)
          <div style="display:flex;gap:12px;align-items:flex-start;">
            <div style="width:20px;height:20px;border-radius:50%;border:2px solid {{ $step['done'] ? 'var(--accent)' : 'var(--border)' }};background:{{ $step['done'] ? 'var(--accent)' : 'transparent' }};display:flex;align-items:center;justify-content:center;flex-shrink:0;margin-top:1px;">
              @if($step['done'])<svg width="10" height="10" fill="none" stroke="var(--accent-text)" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><path d="M20 6 9 17l-5-5"/></svg>@endif
            </div>
            <div>
              <div style="font-size:.875rem;font-weight:500;{{ $step['done'] ? '' : 'color:var(--muted);' }}">{{ $step['label'] }}</div>
              @if($step['date'])<div style="font-size:.75rem;color:var(--muted);margin-top:2px;">{{ $step['date'] }}</div>@endif
            </div>
          </div>
        @endforeach
      </div>
    </div>
  </div>
</div>

@endsection
