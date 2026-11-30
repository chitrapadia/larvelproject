<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#f1eee7">
    <title>@yield('title', 'Appointments') · Maison</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter+Tight:wght@400..800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}?v=20261029-6">
</head>
<body>
<svg class="icon-definitions" xmlns="http://www.w3.org/2000/svg" aria-hidden="true" focusable="false">
  <symbol id="lucide-scissors" viewBox="0 0 24 24"><circle cx="6" cy="6" r="3"/><circle cx="6" cy="18" r="3"/><path d="M8.12 8.12 12 12m0 0 8 8M14.8 9.2 20 4M8.12 15.88 12 12"/></symbol>
  <symbol id="lucide-calendar-days" viewBox="0 0 24 24"><rect width="18" height="18" x="3" y="4" rx="2"/><path d="M16 2v4M8 2v4M3 10h18M8 14h.01M12 14h.01M16 14h.01M8 18h.01M12 18h.01M16 18h.01"/></symbol>
  <symbol id="lucide-plus" viewBox="0 0 24 24"><path d="M12 5v14M5 12h14"/></symbol>
  <symbol id="lucide-search" viewBox="0 0 24 24"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.35-4.35"/></symbol>
  <symbol id="lucide-chevron-down" viewBox="0 0 24 24"><path d="m6 9 6 6 6-6"/></symbol>
  <symbol id="lucide-chevron-left" viewBox="0 0 24 24"><path d="m15 18-6-6 6-6"/></symbol>
  <symbol id="lucide-chevron-right" viewBox="0 0 24 24"><path d="m9 18 6-6-6-6"/></symbol>
  <symbol id="lucide-check" viewBox="0 0 24 24"><path d="m20 6-11 11-5-5"/></symbol>
  <symbol id="lucide-clock-3" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/></symbol>
  <symbol id="lucide-sparkles" viewBox="0 0 24 24"><path d="m12 3 1.9 5.8L20 11l-6.1 2.2L12 19l-1.9-5.8L4 11l6.1-2.2L12 3ZM19 14l1.1 3.1L23 18l-2.9 1-1.1 3-1-3-3-1 3-.9 1-3.1ZM5 2l.8 2.2L8 5l-2.2.8L5 8l-.8-2.2L2 5l2.2-.8L5 2Z"/></symbol>
  <symbol id="lucide-user-round" viewBox="0 0 24 24"><circle cx="12" cy="8" r="5"/><path d="M20 21a8 8 0 0 0-16 0"/></symbol>
  <symbol id="lucide-more-horizontal" viewBox="0 0 24 24"><circle cx="12" cy="12" r="1"/><circle cx="19" cy="12" r="1"/><circle cx="5" cy="12" r="1"/></symbol>
  <symbol id="lucide-arrow-up-right" viewBox="0 0 24 24"><path d="M7 17 17 7M7 7h10v10"/></symbol>
  <symbol id="lucide-trash-2" viewBox="0 0 24 24"><path d="M3 6h18M8 6V4h8v2m3 0-1 14H6L5 6m4 4v6m6-6v6"/></symbol>
  <symbol id="lucide-calendar-plus" viewBox="0 0 24 24"><rect width="18" height="18" x="3" y="4" rx="2"/><path d="M16 2v4M8 2v4M3 10h18M12 14v4m-2-2h4"/></symbol>
  <symbol id="lucide-phone" viewBox="0 0 24 24"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.8 19.8 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6A19.8 19.8 0 0 1 2.12 4.18 2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72l.38 2.73a2 2 0 0 1-.57 1.72L7.5 9.59a16 16 0 0 0 6 6l1.42-1.42a2 2 0 0 1 1.72-.57l2.73.38A2 2 0 0 1 21 16Z"/></symbol>
</svg>
<aside class="sidebar"><a class="brand" href="{{ route('appointments.index') }}"><span class="brand-mark"><x-icon name="scissors" size="19" /></span><span>maison<small>HAIR · SKIN · NAILS</small></span></a>
<p class="nav-label">YOUR STUDIO</p><a class="nav-link {{ request()->routeIs('appointments.index') || request()->routeIs('appointments.show') || request()->routeIs('appointments.edit') ? 'active' : '' }}" href="{{ route('appointments.index') }}" aria-current="{{ request()->routeIs('appointments.index') || request()->routeIs('appointments.show') || request()->routeIs('appointments.edit') ? 'page' : 'false' }}"><x-icon name="calendar-days" size="18" /> Schedule</a><a class="nav-link {{ request()->routeIs('appointments.create') ? 'active' : '' }}" href="{{ route('appointments.create') }}" aria-current="{{ request()->routeIs('appointments.create') ? 'page' : 'false' }}"><x-icon name="plus" size="18" /> New appointment</a>
<div class="sidebar-note"><span class="note-star"><x-icon name="sparkles" size="15" /> A NOTE FOR TODAY</span><strong>Make room for a good day.</strong><p>A little breathing space between visits makes all the difference.</p></div>
<div class="profile"><div class="avatar"><x-icon name="user-round" size="17" /></div><div><strong>{{ auth()->user()->name }}</strong><small>Studio manager</small></div></div></aside>
<main class="main"><header class="topbar"><div class="breadcrumb">MAISON <span>/</span> @yield('crumb', 'Schedule')</div><div class="top-actions"><span class="today-label">{{ now()->format('D, j M Y') }}</span><form method="POST" action="{{ route('logout') }}">@csrf<button class="logout-button" type="submit">Log out</button></form></div></header>
<section class="content">@if(session('success'))<div class="flash"><x-icon name="check" size="16" /> {{ session('success') }} <button aria-label="Dismiss notification" onclick="this.parentElement.remove()">×</button></div>@endif @yield('content')</section></main>
<script src="{{ asset('js/custom-selects.js') }}?v=20261029-3" defer></script>
<script src="{{ asset('js/custom-datetime.js') }}?v=20261029-3" defer></script>
<script src="{{ asset('js/form-validation.js') }}?v=20261029-1" defer></script>
</body></html>
