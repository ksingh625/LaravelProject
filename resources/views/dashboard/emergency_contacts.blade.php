@extends('layouts.app')
@section('title', 'Emergency Contacts')

@section('content')

<div class="page-header">
  <div>
    <div class="page-title">Emergency Contacts</div>
    <div class="page-subtitle">Quick access to campus safety and emergency services</div>
  </div>
</div>

<div class="alert alert-danger" style="margin-bottom:24px;">
  <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><path d="M10.29 3.86 1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>
  In case of immediate danger, call <strong>Police: 100</strong> or <strong>Women's Helpline: 1091</strong> immediately.
</div>

@if($contacts->isEmpty())
  <div class="alert alert-info">No emergency contacts configured yet.</div>
@else
  @php
    $iconPaths = [
      'Campus Security'       => '<path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>',
      "Women's Helpline"      => '<path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/>',
      'Police Emergency'      => '<path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><path d="M9 12l2 2 4-4"/>',
      'Medical Emergency'     => '<path d="M8 19H5a2 2 0 0 1-2-2V7a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2v5"/><path d="M16 14h6"/><path d="M19 11v6"/>',
      'Anti-Ragging'          => '<circle cx="12" cy="12" r="10"/><path d="M12 8v4m0 4h.01"/>',
      'Warden Office'         => '<rect x="3" y="3" width="18" height="18" rx="2"/><path d="M9 3v18M15 3v18M3 9h18M3 15h18"/>',
      'Student Counselor'     => '<path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/>',
    ];
  @endphp

  <div class="contact-grid">
    @foreach($contacts as $contact)
      <div class="contact-card">
        <div class="contact-icon-wrap">
          <svg width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
            {!! $iconPaths[$contact->title] ?? '<path d="M3 5a2 2 0 0 1 2-2h2l2 4-2 2a15 15 0 0 0 6 6l2-2 4 2v2a2 2 0 0 1-2 2A17 17 0 0 1 3 5z"/>' !!}
          </svg>
        </div>
        <div class="contact-name">{{ $contact->title }}</div>
        <div class="contact-phone">{{ $contact->phone }}</div>
        @if($contact->email)
          <div class="contact-email">
            <a href="mailto:{{ $contact->email }}">{{ $contact->email }}</a>
          </div>
        @endif
      </div>
    @endforeach
  </div>
@endif

@endsection
