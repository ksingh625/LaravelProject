<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login — CampusShield</title>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>

<div class="auth-page">
  {{-- Left panel --}}
  <div class="auth-left">
    <div style="max-width:420px;width:100%;">
      <div style="display:flex;align-items:center;gap:10px;margin-bottom:40px;">
        <div class="brand-icon" style="width:36px;height:36px;">
          <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
        </div>
        <span style="font-size:1.25rem;font-weight:600;color:var(--text);">CampusShield</span>
      </div>

      <h2 style="font-size:1.8rem;font-weight:700;margin-bottom:12px;">Keeping campus<br>safe together.</h2>
      <p style="color:var(--muted);font-size:.9rem;line-height:1.7;">A secure, anonymous platform for reporting and monitoring safety incidents on campus. Your voice matters.</p>

      {{-- Stats --}}
      <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;margin-top:36px;">
        @php
          $stats = \App\Models\Incident::count();
          $resolved = \App\Models\Incident::where('status','resolved')->count();
          $users = \App\Models\User::where('role','student')->count();
          $rate = $stats > 0 ? round($resolved/$stats*100) : 0;
        @endphp
        <div style="background:var(--bg);border:1px solid var(--border);border-radius:var(--radius-sm);padding:16px;">
          <div style="font-size:1.6rem;font-weight:700;color:var(--accent);">{{ $stats }}</div>
          <div style="font-size:.78rem;color:var(--muted);margin-top:4px;">Reports Filed</div>
        </div>
        <div style="background:var(--bg);border:1px solid var(--border);border-radius:var(--radius-sm);padding:16px;">
          <div style="font-size:1.6rem;font-weight:700;color:var(--green);">{{ $rate }}%</div>
          <div style="font-size:.78rem;color:var(--muted);margin-top:4px;">Resolution Rate</div>
        </div>
        <div style="background:var(--bg);border:1px solid var(--border);border-radius:var(--radius-sm);padding:16px;">
          <div style="font-size:1.6rem;font-weight:700;color:var(--blue);">{{ $users }}</div>
          <div style="font-size:.78rem;color:var(--muted);margin-top:4px;">Students Protected</div>
        </div>
        <div style="background:var(--bg);border:1px solid var(--border);border-radius:var(--radius-sm);padding:16px;">
          <div style="font-size:1.6rem;font-weight:700;color:var(--yellow);">24/7</div>
          <div style="font-size:.78rem;color:var(--muted);margin-top:4px;">Always Available</div>
        </div>
      </div>
    </div>
  </div>

  {{-- Right panel --}}
  <div class="auth-right">
    <div class="auth-card">
      <div class="auth-title">Welcome back</div>
      <div class="auth-subtitle">Sign in to your account to continue</div>

      @if($errors->any())
        <div class="alert alert-danger" style="margin-bottom:20px;">
          <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
          {{ $errors->first() }}
        </div>
      @endif
      @if(session('success'))
        <div class="alert alert-success" style="margin-bottom:20px;">
          <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><path d="M20 6 9 17l-5-5"/></svg>
          {{ session('success') }}
        </div>
      @endif

      <form method="POST" action="{{ route('login') }}">
        @csrf
        <div class="form-group">
          <label class="form-label" for="email">Email Address</label>
          <input id="email" type="email" name="email" class="form-control" value="{{ old('email') }}" required autofocus placeholder="you@student.edu">
        </div>
        <div class="form-group">
          <label class="form-label" for="password">Password</label>
          <input id="password" type="password" name="password" class="form-control" required placeholder="••••••••">
        </div>
        <div style="display:flex;align-items:center;gap:8px;margin-bottom:24px;">
          <input type="checkbox" id="remember" name="remember" style="width:16px;height:16px;accent-color:var(--accent);">
          <label for="remember" style="font-size:.85rem;color:var(--muted);cursor:pointer;">Remember me</label>
        </div>
        <button type="submit" class="btn btn-primary" style="width:100%;justify-content:center;">Sign In</button>
      </form>

      <p style="margin-top:20px;text-align:center;font-size:.85rem;color:var(--muted);">
        Don't have an account? <a href="{{ route('register') }}" style="color:var(--accent);font-weight:500;">Create one</a>
      </p>

      <div style="margin-top:16px;text-align:center;">
        <a href="{{ route('lang.switch', app()->getLocale()=='en'?'hi':'en') }}" style="font-size:.78rem;color:var(--muted-2);">
          {{ app()->getLocale()=='en' ? 'View in Hindi' : 'View in English' }}
        </a>
      </div>
    </div>
  </div>
</div>

</body>
</html>
