<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ __('messages.register') }} – {{ __('messages.app_name') }}</title>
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

        <h2 style="margin-bottom:20px; font-size:1.2rem;">Create Student Account</h2>

        @if($errors->any())
            <div class="alert alert-danger">
                <ul style="margin:0; padding-left:16px;">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('register') }}">
            @csrf

            <div class="form-group">
                <label class="form-label" for="name">Full Name</label>
                <input id="name" type="text" name="name" class="form-control {{ $errors->has('name') ? 'is-invalid' : '' }}"
                       value="{{ old('name') }}" required placeholder="Your full name">
                @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="form-group">
                <label class="form-label" for="email">Email Address</label>
                <input id="email" type="email" name="email" class="form-control {{ $errors->has('email') ? 'is-invalid' : '' }}"
                       value="{{ old('email') }}" required placeholder="you@student.edu">
                @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="form-group">
                <label class="form-label" for="password">Password</label>
                <input id="password" type="password" name="password" class="form-control {{ $errors->has('password') ? 'is-invalid' : '' }}"
                       required placeholder="Minimum 6 characters">
                @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="form-group">
                <label class="form-label" for="password_confirmation">Confirm Password</label>
                <input id="password_confirmation" type="password" name="password_confirmation"
                       class="form-control" required placeholder="Re-enter password">
            </div>

            <button type="submit" class="btn btn-primary" style="width:100%; justify-content:center;">
                {{ __('messages.register') }}
            </button>
        </form>

        <p style="margin-top:18px; text-align:center; font-size:0.88rem; color:var(--text-muted);">
            Already have an account? <a href="{{ route('login') }}">{{ __('messages.login') }}</a>
        </p>
    </div>
</div>
</body>
</html>
