<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>@yield('title', 'CampusShield')</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="{{ asset('css/app.css') }}">
  @stack('styles')
</head>
<body>

<nav class="navbar">
  {{-- Brand + Links --}}
  <div style="display:flex;align-items:center;gap:32px;">
    <a href="{{ url('/') }}" class="navbar-brand">
      <div class="brand-icon">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
      </div>
      CampusShield
    </a>

    <nav class="nav-center">
      @auth
        @if(auth()->user()->isAdmin())
          <a href="{{ route('admin.dashboard') }}"   class="nav-link {{ request()->routeIs('admin.dashboard')  ? 'active':'' }}">Home</a>
          <a href="{{ route('incidents.index') }}"   class="nav-link {{ request()->routeIs('incidents.index')  ? 'active':'' }}">Reports</a>
          <a href="{{ route('admin.users') }}"       class="nav-link {{ request()->routeIs('admin.users')      ? 'active':'' }}">Users</a>
          <a href="{{ route('unsafe.zones') }}"      class="nav-link {{ request()->routeIs('unsafe.zones')     ? 'active':'' }}">Zones</a>
          <a href="{{ route('emergency.contacts') }}" class="nav-link {{ request()->routeIs('emergency.contacts') ? 'active':'' }}">Contacts</a>
        @else
          <a href="{{ route('dashboard') }}"         class="nav-link {{ request()->routeIs('dashboard')        ? 'active':'' }}">Home</a>
          <a href="{{ route('incidents.index') }}"   class="nav-link {{ request()->routeIs('incidents.index')  ? 'active':'' }}">My Reports</a>
          <a href="{{ route('incidents.create') }}"  class="nav-link {{ request()->routeIs('incidents.create') ? 'active':'' }}">Report Incident</a>
          <a href="{{ route('unsafe.zones') }}"      class="nav-link {{ request()->routeIs('unsafe.zones')     ? 'active':'' }}">Unsafe Zones</a>
          <a href="{{ route('emergency.contacts') }}" class="nav-link {{ request()->routeIs('emergency.contacts') ? 'active':'' }}">Help</a>
        @endif
      @endauth
    </nav>
  </div>

  {{-- Right side --}}
  <div class="nav-right">
    @auth
      <button class="icon-btn" title="Search">
        <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.35-4.35"/></svg>
      </button>
      <button class="icon-btn" title="Notifications">
        <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><path d="M6 8a6 6 0 0 1 12 0c0 7 3 9 3 9H3s3-2 3-9"/><path d="M10.3 21a1.94 1.94 0 0 0 3.4 0"/></svg>
      </button>

      <div class="nav-profile">
        <img src="https://ui-avatars.com/api/?name={{ urlencode(auth()->user()->name) }}&background=eaddff&color=1a0040&bold=true&size=80" alt="{{ auth()->user()->name }}" class="nav-avatar">
        <div>
          <div class="nav-user-name">{{ auth()->user()->name }}</div>
          <div class="nav-user-role">{{ ucfirst(auth()->user()->role) }}</div>
        </div>
      </div>

      <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit" class="btn btn-ghost btn-sm">Logout</button>
      </form>
    @else
      <a href="{{ route('login') }}"    class="btn btn-ghost btn-sm">Login</a>
      <a href="{{ route('register') }}" class="btn btn-primary btn-sm">Register</a>
    @endauth
  </div>
</nav>

{{-- Flash messages --}}
<div style="max-width:1420px;margin:0 auto;padding:0 36px;">
  @if(session('success'))
    <div class="alert alert-success" style="margin-top:16px;">
      <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><path d="M20 6 9 17l-5-5"/></svg>
      {{ session('success') }}
    </div>
  @endif
  @if(session('error'))
    <div class="alert alert-danger" style="margin-top:16px;">
      <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
      {{ session('error') }}
    </div>
  @endif
</div>

<div class="page">
  @yield('content')
</div>

@stack('scripts')
</body>
</html>
