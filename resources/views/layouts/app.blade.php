<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Campus Shield') – {{ __('messages.tagline') }}</title>
    <meta name="description" content="Campus Shield – Women Safety Reporting and Monitoring System for college campuses.">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    @stack('styles')
</head>
<body>

{{-- ===== NAVBAR ===== --}}
<nav class="navbar">
    <a href="{{ auth()->check() && auth()->user()->isAdmin() ? route('admin.dashboard') : route('dashboard') }}" class="navbar-brand">
        <span class="shield-icon">🛡️</span>
        {{ __('messages.app_name') }}
    </a>

    <ul class="navbar-nav">
        @auth
            @if(auth()->user()->isAdmin())
                <li><a href="{{ route('admin.dashboard') }}">🏠 Admin Panel</a></li>
                <li><a href="{{ route('incidents.index') }}">📋 All Reports</a></li>
                <li><a href="{{ route('admin.users') }}">👥 Users</a></li>
            @else
                <li><a href="{{ route('dashboard') }}">🏠 {{ __('messages.dashboard') }}</a></li>
                <li><a href="{{ route('incidents.index') }}">📋 {{ __('messages.my_incidents') }}</a></li>
                <li><a href="{{ route('incidents.create') }}">➕ {{ __('messages.report_incident') }}</a></li>
                <li><a href="{{ route('unsafe.zones') }}">⚠️ {{ __('messages.unsafe_zones') }}</a></li>
                <li><a href="{{ route('emergency.contacts') }}">📞 Help</a></li>
            @endif

            {{-- Language Switcher --}}
            <li>
                @if(app()->getLocale() == 'en')
                    <a href="{{ route('lang.switch', 'hi') }}" class="lang-btn">🇮🇳 हिंदी</a>
                @else
                    <a href="{{ route('lang.switch', 'en') }}" class="lang-btn">🇬🇧 English</a>
                @endif
            </li>

            <li>
                <form method="POST" action="{{ route('logout') }}" style="display:inline;">
                    @csrf
                    <button type="submit" class="btn-nav-logout">{{ __('messages.logout') }}</button>
                </form>
            </li>
        @else
            <li><a href="{{ route('login') }}">{{ __('messages.login') }}</a></li>
            <li><a href="{{ route('register') }}">{{ __('messages.register') }}</a></li>
        @endauth
    </ul>
</nav>

{{-- ===== PAGE BODY ===== --}}
<div class="page-wrapper">
    @auth
    {{-- Sidebar --}}
    <aside class="sidebar">
        @if(auth()->user()->isAdmin())
            <div class="sidebar-title">Admin</div>
            <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <span class="icon">📊</span> Dashboard
            </a>
            <a href="{{ route('incidents.index') }}" class="{{ request()->routeIs('incidents.*') ? 'active' : '' }}">
                <span class="icon">📋</span> All Incidents
            </a>
            <a href="{{ route('admin.users') }}" class="{{ request()->routeIs('admin.users') ? 'active' : '' }}">
                <span class="icon">👥</span> Manage Users
            </a>
            <a href="{{ route('unsafe.zones') }}" class="{{ request()->routeIs('unsafe.zones') ? 'active' : '' }}">
                <span class="icon">⚠️</span> Unsafe Zones
            </a>
            <a href="{{ route('emergency.contacts') }}" class="{{ request()->routeIs('emergency.contacts') ? 'active' : '' }}">
                <span class="icon">📞</span> Emergency Contacts
            </a>
        @else
            <div class="sidebar-title">Student</div>
            <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <span class="icon">🏠</span> {{ __('messages.dashboard') }}
            </a>
            <a href="{{ route('incidents.index') }}" class="{{ request()->routeIs('incidents.*') ? 'active' : '' }}">
                <span class="icon">📋</span> {{ __('messages.my_incidents') }}
            </a>
            <a href="{{ route('incidents.create') }}" class="{{ request()->routeIs('incidents.create') ? 'active' : '' }}">
                <span class="icon">➕</span> {{ __('messages.report_incident') }}
            </a>
            <a href="{{ route('unsafe.zones') }}" class="{{ request()->routeIs('unsafe.zones') ? 'active' : '' }}">
                <span class="icon">⚠️</span> {{ __('messages.unsafe_zones') }}
            </a>
            <a href="{{ route('emergency.contacts') }}" class="{{ request()->routeIs('emergency.contacts') ? 'active' : '' }}">
                <span class="icon">📞</span> {{ __('messages.emergency_contacts') }}
            </a>
        @endif
    </aside>
    @endauth

    <main class="main-content">
        {{-- Flash Messages --}}
        @if(session('success'))
            <div class="alert alert-success">✅ {{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger">❌ {{ session('error') }}</div>
        @endif

        @yield('content')
    </main>
</div>

<footer class="footer">
    🛡️ {{ __('messages.app_name') }} &copy; {{ date('Y') }} – {{ __('messages.tagline') }}
</footer>

@stack('scripts')
</body>
</html>
