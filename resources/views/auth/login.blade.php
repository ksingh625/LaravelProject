<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ __('messages.login') }} – {{ __('messages.app_name') }}</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
<div class="auth-wrapper">
    <div class="auth-card">
        <div class="auth-logo">
            <div class="shield">🛡️</div>
            <h1>{{ __('messages.app_name') }}</h1>
            <p>{{ __('messages.tagline') }}</p>
        </div>

        <h2 style="margin-bottom:20px; font-size:1.2rem;">{{ __('messages.login') }}</h2>

        @if($errors->any())
            <div class="alert alert-danger">{{ $errors->first() }}</div>
        @endif

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <form method="POST" action="{{ route('login') }}">
            @csrf

            <div class="form-group">
                <label class="form-label" for="email">Email Address</label>
                <input id="email" type="email" name="email" class="form-control {{ $errors->has('email') ? 'is-invalid' : '' }}"
                       value="{{ old('email') }}" required autofocus placeholder="you@student.edu">
                @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="form-group">
                <label class="form-label" for="password">Password</label>
                <input id="password" type="password" name="password" class="form-control {{ $errors->has('password') ? 'is-invalid' : '' }}"
                       required placeholder="••••••••">
                @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="form-check" style="margin-bottom:18px;">
                <input type="checkbox" id="remember" name="remember">
                <label for="remember" style="font-size:0.88rem;">Remember me</label>
            </div>

            <button type="submit" class="btn btn-primary" style="width:100%; justify-content:center;">
                {{ __('messages.login') }}
            </button>
        </form>

        <p style="margin-top:18px; text-align:center; font-size:0.88rem; color: var(--text-muted);">
            Don't have an account? <a href="{{ route('register') }}">{{ __('messages.register') }}</a>
        </p>

        <div style="margin-top: 16px; text-align:center;">
            <a href="{{ route('lang.switch', app()->getLocale() == 'en' ? 'hi' : 'en') }}"
               style="font-size:0.82rem; color:var(--text-muted);">
                {{ app()->getLocale() == 'en' ? '🇮🇳 हिंदी में देखें' : '🇬🇧 View in English' }}
            </a>
        </div>
    </div>
</div>
</body>
</html>
