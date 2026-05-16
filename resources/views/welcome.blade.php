@extends('layouts.app')
@section('title', 'CampusShield — Safer Campuses Together')

@push('styles')
<style>
  /* ── Landing-page overrides — black / white / red only ── */
  :root {
    --lp-red:    #dc2626;
    --lp-black:  #0a0a0a;
    --lp-dark:   #171717;
    --lp-gray:   #f5f5f5;
    --lp-border: #e5e5e5;
    --lp-muted:  #737373;
  }

  /* Full-width override for landing */
  .page { padding: 0; max-width: 100%; }

  /* ── Shared section shell ── */
  .lp-sec { padding: 80px 64px; }

  /* ── HERO ── */
  .lp-hero { display: flex; align-items: center; min-height: calc(100vh - 68px); gap: 60px; background: #fff; }
  .lp-hero-left { flex: 1; max-width: 580px; }
  .lp-badge {
    display: inline-flex; align-items: center; gap: 8px;
    border: 1.5px solid var(--lp-border); border-radius: 99px;
    padding: 6px 16px; font-size: .78rem; font-weight: 600;
    color: var(--lp-muted); margin-bottom: 28px;
  }
  .lp-badge-dot { width: 7px; height: 7px; background: var(--lp-red); border-radius: 50%; animation: blink 2s infinite; }
  @keyframes blink { 0%,100%{opacity:1;} 50%{opacity:.3;} }

  .lp-hero h1 {
    font-size: 3.8rem; font-weight: 800; line-height: 1.08;
    letter-spacing: -.04em; color: var(--lp-black); margin-bottom: 22px;
  }
  .lp-hero h1 em { font-style: normal; color: var(--lp-red); }
  .lp-hero-sub { font-size: 1.05rem; color: var(--lp-muted); max-width: 460px; line-height: 1.75; margin-bottom: 36px; }
  .lp-hero-btns { display: flex; gap: 14px; flex-wrap: wrap; }

  .btn-lp-dark {
    display: inline-block; padding: 14px 32px; border-radius: 8px;
    background: var(--lp-black); color: #fff; font-weight: 600; font-size: .95rem;
    transition: background .2s;
  }
  .btn-lp-dark:hover { background: #333; color: #fff; }
  .btn-lp-outline {
    display: inline-block; padding: 14px 32px; border-radius: 8px;
    border: 1.5px solid var(--lp-border); color: var(--lp-black); font-weight: 500; font-size: .95rem;
    transition: border-color .2s;
  }
  .btn-lp-outline:hover { border-color: #999; }

  .lp-stats { display: flex; gap: 40px; margin-top: 52px; flex-wrap: wrap; }
  .lp-stat strong { display: block; font-size: 2.2rem; font-weight: 800; letter-spacing: -.04em; color: var(--lp-black); }
  .lp-stat strong.red { color: var(--lp-red); }
  .lp-stat span { font-size: .8rem; color: var(--lp-muted); }

  .lp-hero-right { flex: 1; display: flex; justify-content: center; align-items: center; }

  /* ── STAT STRIP ── */
  .lp-strip { display: grid; grid-template-columns: repeat(4,1fr); background: var(--lp-black); }
  .lp-strip-block { padding: 36px 32px; border-right: 1px solid #262626; }
  .lp-strip-block:last-child { border-right: none; }
  .lp-strip-block strong { display: block; font-size: 2.4rem; font-weight: 800; letter-spacing: -.04em; color: var(--lp-red); }
  .lp-strip-block p { font-size: .82rem; color: #737373; margin-top: 6px; }

  /* ── FEATURE SECTIONS ── */
  .lp-feat { display: flex; align-items: center; gap: 80px; }
  .lp-feat.rev { flex-direction: row-reverse; }
  .lp-feat-content { flex: 1; }
  .lp-feat-label { font-size: .72rem; font-weight: 700; text-transform: uppercase; letter-spacing: .1em; color: var(--lp-red); margin-bottom: 12px; }
  .lp-feat-h2 { font-size: 2.2rem; font-weight: 800; line-height: 1.15; letter-spacing: -.04em; color: var(--lp-black); margin-bottom: 16px; }
  .lp-feat-p { font-size: .95rem; color: var(--lp-muted); line-height: 1.8; max-width: 440px; }
  .lp-feat-visual { flex: 1; display: flex; justify-content: center; }

  /* dark feature */
  .lp-sec-dark { background: var(--lp-dark); }
  .lp-sec-dark .lp-feat-h2 { color: #fff; }
  .lp-sec-dark .lp-feat-p  { color: #a3a3a3; }

  /* ── STEPS ── */
  .lp-steps { display: grid; grid-template-columns: repeat(3,1fr); gap: 2px; background: var(--lp-border); border: 1.5px solid var(--lp-border); border-radius: 16px; overflow: hidden; }
  .lp-step { background: #fff; padding: 36px 28px; }
  .lp-step-num { font-size: .7rem; font-weight: 700; color: var(--lp-red); border: 1.5px solid var(--lp-red); border-radius: 99px; padding: 3px 10px; display: inline-block; margin-bottom: 16px; }
  .lp-step h3 { font-size: 1.1rem; font-weight: 700; letter-spacing: -.02em; margin-bottom: 8px; color: var(--lp-black); }
  .lp-step p  { font-size: .88rem; color: var(--lp-muted); line-height: 1.7; }

  /* ── CTA DARK ROUNDED ── */
  .lp-cta {
    background: var(--lp-black); border-radius: 24px;
    padding: 80px; text-align: center; margin: 0 64px 80px;
  }
  .lp-cta h2 { font-size: 2.8rem; font-weight: 800; letter-spacing: -.04em; color: #fff; margin-bottom: 16px; }
  .lp-cta p  { font-size: 1rem; color: #737373; max-width: 480px; margin: 0 auto 36px; line-height: 1.7; }
  .btn-lp-red { display: inline-block; padding: 14px 34px; border-radius: 8px; background: var(--lp-red); color: #fff; font-weight: 600; font-size: .95rem; transition: opacity .2s; }
  .btn-lp-red:hover { opacity: .88; color: #fff; }
  .btn-lp-ghost { display: inline-block; padding: 14px 34px; border-radius: 8px; border: 1.5px solid #333; color: #d4d4d4; font-weight: 500; font-size: .95rem; }

  @media (max-width: 900px) {
    .lp-sec { padding: 48px 24px; }
    .lp-hero { flex-direction: column; padding: 48px 24px 64px; min-height: auto; }
    .lp-hero h1 { font-size: 2.6rem; }
    .lp-feat, .lp-feat.rev { flex-direction: column; gap: 32px; }
    .lp-strip { grid-template-columns: 1fr 1fr; }
    .lp-steps { grid-template-columns: 1fr; }
    .lp-cta { margin: 0 20px 48px; padding: 48px 24px; }
    .lp-cta h2 { font-size: 2rem; }
  }
</style>
@endpush

@section('content')

{{-- ── HERO ─────────────────────────────────────────────────── --}}
<section class="lp-sec lp-hero">
  <div class="lp-hero-left">
    <div class="lp-badge">
      <span class="lp-badge-dot"></span>
      Campus safety, reimagined
    </div>
    <h1>Report.<br><em>Protect.</em><br>Act faster.</h1>
    <p class="lp-hero-sub">A secure, anonymous platform for reporting women's safety incidents, monitoring unsafe zones, and rapidly accessing emergency help on campus.</p>
    <div class="lp-hero-btns">
      @auth
        <a href="{{ route('dashboard') }}" class="btn-lp-dark">Go to Dashboard</a>
      @else
        <a href="{{ route('register') }}" class="btn-lp-dark">Get Started Free</a>
        <a href="{{ route('login') }}"    class="btn-lp-outline">Sign In</a>
      @endauth
    </div>
    <div class="lp-stats">
      <div class="lp-stat"><strong>{{ $stats['reports'] }}+</strong><span>Incidents tracked</span></div>
      <div class="lp-stat"><strong class="red">{{ $stats['reports'] > 0 ? round($stats['resolved']/$stats['reports']*100) : 0 }}%</strong><span>Resolution rate</span></div>
      <div class="lp-stat"><strong>{{ $stats['users'] }}+</strong><span>Students protected</span></div>
    </div>
  </div>

  {{-- Dashboard preview illustration (SVG, black/white/red) --}}
  <div class="lp-hero-right">
    <svg width="460" height="340" viewBox="0 0 460 340" fill="none" xmlns="http://www.w3.org/2000/svg">
      <!-- Floating bg cards -->
      <rect x="340" y="10" width="80" height="56" rx="10" fill="#f5f5f5" stroke="#e5e5e5"/>
      <rect x="360" y="260" width="70" height="50" rx="8"  fill="#f5f5f5" stroke="#e5e5e5"/>
      <rect x="10"  y="60"  width="60" height="44" rx="8"  fill="#f5f5f5" stroke="#e5e5e5"/>
      <!-- Main card -->
      <rect x="50" y="40" width="290" height="260" rx="18" fill="#f5f5f5" stroke="#e5e5e5"/>
      <!-- Card header -->
      <rect x="68" y="60" width="140" height="9" rx="3" fill="#e5e5e5"/>
      <rect x="68" y="76" width="90" height="7" rx="3" fill="#e5e5e5"/>
      <!-- Bar chart -->
      <rect x="68"  y="220" width="14" height="50" rx="3" fill="#e5e5e5"/>
      <rect x="90"  y="200" width="14" height="70" rx="3" fill="#e5e5e5"/>
      <rect x="112" y="215" width="14" height="55" rx="3" fill="#e5e5e5"/>
      <rect x="134" y="185" width="14" height="85" rx="3" fill="#dc2626"/>
      <rect x="156" y="205" width="14" height="65" rx="3" fill="#e5e5e5"/>
      <rect x="178" y="218" width="14" height="52" rx="3" fill="#e5e5e5"/>
      <rect x="200" y="192" width="14" height="78" rx="3" fill="#dc2626" opacity=".6"/>
      <rect x="222" y="210" width="14" height="60" rx="3" fill="#e5e5e5"/>
      <rect x="244" y="200" width="14" height="70" rx="3" fill="#e5e5e5"/>
      <!-- Tooltip -->
      <rect x="118" y="148" width="100" height="36" rx="8" fill="#0a0a0a"/>
      <text x="128" y="163" font-family="Inter,sans-serif" font-size="9" font-weight="700" fill="#fff">This week</text>
      <text x="128" y="177" font-family="Inter,sans-serif" font-size="8" fill="#737373">{{ $stats['reports'] }} total cases</text>
      <!-- Pie chart -->
      <circle cx="310" cy="130" r="36" fill="#fff" stroke="#e5e5e5"/>
      <path d="M310 130 L310 94 A36 36 0 0 1 341 148 Z" fill="#dc2626" opacity=".85"/>
      <path d="M310 130 L341 148 A36 36 0 0 1 278 148 Z" fill="#0a0a0a" opacity=".6"/>
      <!-- Small circles -->
      <circle cx="370" cy="220" r="24" fill="#f5f5f5" stroke="#e5e5e5"/>
      <path d="M370 220 L370 196 A24 24 0 0 1 390 232 Z" fill="#dc2626" opacity=".7"/>
    </svg>
  </div>
</section>

{{-- ── STATS STRIP (black) ──────────────────────────────────── --}}
<div class="lp-strip">
  <div class="lp-strip-block"><strong>{{ $stats['reports'] }}+</strong><p>Total incidents reported</p></div>
  <div class="lp-strip-block"><strong>{{ $stats['resolved'] }}+</strong><p>Cases resolved to date</p></div>
  <div class="lp-strip-block"><strong>{{ $stats['users'] }}+</strong><p>Students protected</p></div>
  <div class="lp-strip-block"><strong>24/7</strong><p>Always-on platform availability</p></div>
</div>

{{-- ── FEATURE 1: white bg ──────────────────────────────────── --}}
<section class="lp-sec">
  <div class="lp-feat">
    <div class="lp-feat-content">
      <div class="lp-feat-label">Anonymous Reporting</div>
      <h2 class="lp-feat-h2">Report safely, without fear of exposure</h2>
      <p class="lp-feat-p">Submit incident reports completely anonymously. Your identity is encrypted so campus security receives the full picture while you stay protected.</p>
    </div>
    <div class="lp-feat-visual">
      <svg width="300" height="200" viewBox="0 0 300 200" fill="none">
        <rect x="30" y="20" width="240" height="160" rx="16" fill="#f5f5f5" stroke="#e5e5e5"/>
        <rect x="52" y="50" width="180" height="10" rx="3" fill="#e5e5e5"/>
        <rect x="52" y="70" width="130" height="8"  rx="3" fill="#e5e5e5"/>
        <rect x="52" y="88" width="155" height="8"  rx="3" fill="#e5e5e5"/>
        <rect x="52" y="120" width="100" height="34" rx="8" fill="#0a0a0a"/>
        <text x="70" y="142" font-family="Inter,sans-serif" font-size="12" font-weight="600" fill="#fff">Submit</text>
        <circle cx="228" cy="148" r="26" fill="#fff" stroke="#e5e5e5"/>
        <path d="M228 135c-7 0-12.5 5.6-12.5 12.5s5.5 12.5 12.5 12.5" stroke="#0a0a0a" stroke-width="2" stroke-linecap="round"/>
        <circle cx="228" cy="148" r="5" fill="#dc2626"/>
      </svg>
    </div>
  </div>
</section>

{{-- ── FEATURE 2: light gray bg ──────────────────────────────── --}}
<section class="lp-sec" style="background:var(--lp-gray);">
  <div class="lp-feat rev">
    <div class="lp-feat-content">
      <div class="lp-feat-label">Unsafe Zone Monitoring</div>
      <h2 class="lp-feat-h2">Identify high-risk areas before it's too late</h2>
      <p class="lp-feat-p">Reports are aggregated by location and visualised as live campus hotspots. Admins can take proactive action on areas showing repeated incidents.</p>
    </div>
    <div class="lp-feat-visual">
      <svg width="300" height="200" viewBox="0 0 300 200" fill="none">
        <rect x="30" y="20" width="240" height="160" rx="16" fill="#fff" stroke="#e5e5e5"/>
        <line x1="50" y1="60"  x2="250" y2="60"  stroke="#e5e5e5"/>
        <line x1="50" y1="100" x2="250" y2="100" stroke="#e5e5e5"/>
        <line x1="50" y1="140" x2="250" y2="140" stroke="#e5e5e5"/>
        <line x1="100" y1="30" x2="100" y2="170" stroke="#e5e5e5"/>
        <line x1="160" y1="30" x2="160" y2="170" stroke="#e5e5e5"/>
        <line x1="220" y1="30" x2="220" y2="170" stroke="#e5e5e5"/>
        <circle cx="130" cy="80"  r="22" fill="#dc2626" opacity=".18"/>
        <circle cx="130" cy="80"  r="10" fill="#dc2626" opacity=".45"/>
        <circle cx="130" cy="80"  r="4"  fill="#dc2626"/>
        <circle cx="190" cy="125" r="14" fill="#0a0a0a" opacity=".12"/>
        <circle cx="190" cy="125" r="6"  fill="#0a0a0a" opacity=".5"/>
        <circle cx="190" cy="125" r="3"  fill="#0a0a0a"/>
      </svg>
    </div>
  </div>
</section>

{{-- ── FEATURE 3: dark/black bg ─────────────────────────────── --}}
<section class="lp-sec lp-sec-dark">
  <div class="lp-feat">
    <div class="lp-feat-content">
      <div class="lp-feat-label">Real-Time Admin Alerts</div>
      <h2 class="lp-feat-h2">Instant notification the moment a report is filed</h2>
      <p class="lp-feat-p">Every report instantly notifies campus admins with full context — category, location, timestamp, evidence — so action begins in seconds, not hours.</p>
    </div>
    <div class="lp-feat-visual">
      <svg width="300" height="210" viewBox="0 0 300 210" fill="none">
        <rect x="30" y="20" width="240" height="170" rx="16" fill="#262626" stroke="#333"/>
        <circle cx="60" cy="60" r="16" fill="#333"/>
        <path d="M60 52v8l4 4" stroke="#737373" stroke-width="1.8" stroke-linecap="round"/>
        <rect x="84" y="53" width="60" height="8" rx="2" fill="#dc2626" opacity=".8"/>
        <rect x="84" y="53" width="120" height="8" rx="2" fill="#dc2626" opacity=".3"/>
        <rect x="84" y="66" width="80" height="6" rx="2" fill="#333"/>
        <rect x="44" y="100" width="210" height="52" rx="10" fill="#1a1a1a" stroke="#dc2626" stroke-width="1"/>
        <path d="M64 126c0-7 5.4-13 12-13s12 6 12 13v2H64v-2z" stroke="#dc2626" stroke-width="1.5" fill="none"/>
        <circle cx="76" cy="136" r="2.5" fill="#dc2626"/>
        <text x="94" y="120" font-family="Inter,sans-serif" font-size="9" fill="#a3a3a3">New incident — Library Block</text>
        <rect x="94" y="126" width="130" height="5" rx="2" fill="#333"/>
        <rect x="94" y="136" width="90"  height="5" rx="2" fill="#262626" stroke="#333"/>
      </svg>
    </div>
  </div>
</section>

{{-- ── HOW IT WORKS ─────────────────────────────────────────── --}}
<section class="lp-sec" style="background:#fff;">
  <div style="text-align:center;margin-bottom:8px;" class="lp-feat-label">How it works</div>
  <h2 style="text-align:center;font-size:2.2rem;font-weight:800;letter-spacing:-.04em;color:var(--lp-black);margin-bottom:48px;">Three steps to a safer campus</h2>
  <div class="lp-steps">
    <div class="lp-step">
      <span class="lp-step-num">01</span>
      <h3>File your report</h3>
      <p>Fill in the structured form — pick the exact date and time from a calendar, add location, category, and a description. Optionally upload photo evidence.</p>
    </div>
    <div class="lp-step">
      <span class="lp-step-num">02</span>
      <h3>Admin notified instantly</h3>
      <p>Campus security receives an instant alert and reviews your report. Status moves to "Under Review" — track progress live from your dashboard.</p>
    </div>
    <div class="lp-step">
      <span class="lp-step-num">03</span>
      <h3>Case resolved, zone updated</h3>
      <p>Once resolved, the case closes and the location feeds into the unsafe zone map — keeping the whole campus better informed over time.</p>
    </div>
  </div>
</section>

{{-- ── CTA DARK ROUNDED ─────────────────────────────────────── --}}
<div class="lp-cta">
  <h2>Ready to make your campus safer?</h2>
  <p>Join students already using CampusShield to report incidents and stay protected. Takes less than a minute to sign up.</p>
  <div style="display:flex;justify-content:center;gap:14px;flex-wrap:wrap;">
    @auth
      <a href="{{ route('dashboard') }}" class="btn-lp-red">Go to Dashboard</a>
    @else
      <a href="{{ route('register') }}" class="btn-lp-red">Create Student Account</a>
      <a href="{{ route('login') }}"    class="btn-lp-ghost">Sign In</a>
    @endauth
  </div>
</div>

@endsection
