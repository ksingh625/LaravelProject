@extends('layouts.app')

@section('title', __('messages.emergency_contacts'))

@section('content')
<div class="page-header">
    <h2>📞 {{ __('messages.emergency_contacts') }}</h2>
</div>

<div class="alert alert-danger">
    🚨 In case of immediate danger, call <strong>Police: 100</strong> or <strong>Women's Helpline: 1091</strong> immediately.
</div>

@if($contacts->isEmpty())
    <div class="alert alert-info">No emergency contacts added yet.</div>
@else
    <div class="contact-grid">
        @foreach($contacts as $contact)
        <div class="contact-card">
            <div class="contact-icon">
                @php
                    $icons = [
                        'Campus Security'       => '🔒',
                        "Women's Helpline"      => '👩',
                        'Police Emergency'      => '🚔',
                        'Medical Emergency'     => '🏥',
                        'Anti-Ragging Helpline' => '🛡️',
                        'Warden Office'         => '🏢',
                        'Student Counselor'     => '💬',
                    ];
                @endphp
                {{ $icons[$contact->title] ?? '📞' }}
            </div>
            <h4>{{ $contact->title }}</h4>
            <div class="phone">📱 {{ $contact->phone }}</div>
            @if($contact->email)
                <div class="email-link" style="margin-top:6px;">
                    <a href="mailto:{{ $contact->email }}" class="email-link">✉️ {{ $contact->email }}</a>
                </div>
            @endif
        </div>
        @endforeach
    </div>
@endif
@endsection
