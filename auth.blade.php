<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}"><meta name="theme-color" content="#f3f2ec">
    <title>@yield('title') · Maison Studio</title>
    <link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter+Tight:wght@400..800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/auth.css') }}?v=20261029-1">
</head>
<body class="auth-page">
<header class="auth-header">
    <a class="auth-brand" href="{{ route('login') }}" aria-label="Maison Studio home"><span class="auth-brand-mark">M</span><span>maison<small>HAIR · SKIN · NAILS</small></span></a>
    <span class="auth-header-note">A thoughtful day, well arranged.</span>
</header>
<main class="auth-shell">
    <section class="auth-form-panel" aria-labelledby="auth-title">
        <div class="auth-form-content">@yield('content')</div>
        <p class="auth-footnote">MAISON STUDIO <span>·</span> APPOINTMENT DESK</p>
    </section>
    <aside class="auth-story" aria-label="About Maison Studio">
        <div class="story-orbit orbit-one"></div><div class="story-orbit orbit-two"></div>
        <div class="story-content">
            <p class="story-kicker"><span></span> A LITTLE SPACE FOR YOUR STUDIO</p>
            <h2>A calmer day<br>starts with a<br><em>clear daybook.</em></h2>
            <p class="story-description">Keep every visit, familiar face, and thoughtful detail in one considered place.</p>
            <div class="story-card">
                <div class="story-card-top"><span>YOUR DAY AT A GLANCE</span><span class="story-live"><i></i> STUDIO DESK</span></div>
                <div class="story-visit"><span class="story-time">10:30</span><span class="story-avatar avatar-clay">A</span><span class="story-person"><strong>A fresh start</strong><small>Cut & finish · Amara</small></span><span class="story-dot"></span></div>
                <div class="story-visit"><span class="story-time">12:00</span><span class="story-avatar avatar-sage">M</span><span class="story-person"><strong>A little colour</strong><small>Balayage · Maya</small></span><span class="story-dot"></span></div>
                <div class="story-card-bottom"><span>GOOD WORK TAKES A LITTLE ROOM</span><span>✳</span></div>
            </div>
        </div>
        <span class="story-side-note">MAISON <b>—</b> YOUR STUDIO, IN GOOD ORDER</span>
    </aside>
</main>
<script src="{{ asset('js/form-validation.js') }}?v=20261029-1" defer></script>
</body>
</html>
