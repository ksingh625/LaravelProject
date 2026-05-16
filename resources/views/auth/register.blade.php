<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Register — CampusShield</title>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>

<div class="auth-page">
  {{-- Left brand panel --}}
  <div class="auth-left">
    <div style="max-width:380px;width:100%;">
      <div style="display:flex;align-items:center;gap:10px;margin-bottom:40px;">
        <div class="brand-icon" style="width:36px;height:36px;">
          <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
        </div>
        <span style="font-size:1.25rem;font-weight:600;color:var(--text);">CampusShield</span>
      </div>

      <h2 style="font-size:1.8rem;font-weight:700;margin-bottom:12px;">Join the<br>safety network.</h2>
      <p style="color:var(--muted);font-size:.9rem;line-height:1.7;">Create your student account to report incidents, track campus safety, and get alerts about high-risk areas.</p>

      <div style="margin-top:36px;display:flex;flex-direction:column;gap:14px;">
        @php $features = ['Anonymous reporting supported','Real-time status tracking','Emergency contact access','Unsafe zone alerts']; @endphp
        @foreach($features as $f)
          <div style="display:flex;align-items:center;gap:10px;font-size:.88rem;color:var(--muted);">
            <div style="width:20px;height:20px;border-radius:50%;background:var(--green-dim);display:flex;align-items:center;justify-content:center;flex-shrink:0;">
              <svg width="10" height="10" fill="none" stroke="var(--green)" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><path d="M20 6 9 17l-5-5"/></svg>
            </div>
            {{ $f }}
          </div>
        @endforeach
      </div>
    </div>
  </div>

  {{-- Right form panel --}}
  <div class="auth-right">
    <div class="auth-card">
      <div class="auth-title">Create an account</div>
      <div class="auth-subtitle">Fill in your details to get started</div>

      @if($errors->any())
        <div class="alert alert-danger" style="margin-bottom:20px;">
          <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
          <ul style="margin:0;padding-left:16px;">
            @foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach
          </ul>
        </div>
      @endif

      <form method="POST" action="{{ route('register') }}">
        @csrf
        <div class="form-group">
          <label class="form-label" for="name">Full Name</label>
          <input id="name" type="text" name="name" class="form-control {{ $errors->has('name') ? 'is-invalid':'' }}"
                 value="{{ old('name') }}" required placeholder="Your full name">
          @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="form-group">
          <label class="form-label" for="email">Email Address</label>
          <input id="email" type="email" name="email" class="form-control {{ $errors->has('email') ? 'is-invalid':'' }}"
                 value="{{ old('email') }}" required placeholder="you@student.edu">
          @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="form-group">
          <label class="form-label" for="password">Password</label>
          <input id="password" type="password" name="password" class="form-control {{ $errors->has('password') ? 'is-invalid':'' }}"
                 required placeholder="Minimum 6 characters">
          @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="form-group">
          <label class="form-label" for="password_confirmation">Confirm Password</label>
          <input id="password_confirmation" type="password" name="password_confirmation"
                 class="form-control" required placeholder="Re-enter password">
        </div>

        <button type="submit" class="btn btn-primary" style="width:100%;justify-content:center;">Create Account</button>
      </form>

      <p style="margin-top:20px;text-align:center;font-size:.85rem;color:var(--muted);">
        Already have an account? <a href="{{ route('login') }}" style="color:var(--accent);font-weight:500;">Sign in</a>
      </p>
    </div>
  </div>
</div>

</body>
</html>
