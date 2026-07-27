@extends('layouts.app')

@section('content')

<div class="grid-bg"></div>

<header class="site-header">
    <div class="wrap header-inner">
        <a href="#top" class="brand">AM<span class="brand-dot">.</span></a>
        <nav class="nav">
            <a href="#tentang">Tentang</a>
            <a href="#stack">Stack</a>
            <a href="#proyek">Proyek</a>
            <a href="#kontak" class="nav-cta">Kontak</a>
        </nav>
    </div>
</header>

<main id="top">

    {{-- HERO --}}
    <section class="hero wrap">
        <div class="hero-copy">
            <p class="eyebrow">// Backend Developer</p>
            <h1 class="hero-title">{{ $profile['name'] }}</h1>
            <p class="hero-role">{{ $profile['role'] }}</p>
            <p class="hero-tagline">{{ $profile['tagline'] }}</p>
            <div class="hero-actions">
                <a href="#proyek" class="btn btn-primary">Lihat proyek</a>
                <a href="#kontak" class="btn btn-ghost">Hubungi saya</a>
            </div>
        </div>

        <div class="terminal" aria-hidden="true">
            <div class="terminal-bar">
                <span class="dot dot-r"></span><span class="dot dot-y"></span><span class="dot dot-g"></span>
                <span class="terminal-title">andi@server: ~</span>
            </div>
            <pre class="terminal-body" id="terminalBody" data-lines='@json($terminalLines)'></pre>
        </div>
    </section>

    {{-- ABOUT --}}
    <section id="tentang" class="section wrap">
        <p class="section-label">01 — Tentang</p>
        <div class="about-grid">
            <p class="about-text">
                Saya membangun backend yang dapat diandalkan: struktur database yang masuk akal,
                API yang konsisten, dan kode yang mudah dirawat setelah proyek selesai — bukan
                cuma sampai demo. Fokus utama saya ada di ekosistem Laravel, dari aplikasi web
                internal sampai API yang melayani aplikasi mobile.
            </p>
            <dl class="about-facts">
                <div><dt>Lokasi</dt><dd>{{ $profile['location'] }}</dd></div>
                <div><dt>Fokus</dt><dd>Laravel &amp; REST API</dd></div>
                <div><dt>Status</dt><dd>Terbuka untuk proyek</dd></div>
            </dl>
        </div>
    </section>

    {{-- STACK --}}
    <section id="stack" class="section wrap">
        <p class="section-label">02 — Perangkat</p>
        <div class="stack-grid">
            @foreach ($stack as $group)
                <div class="stack-card">
                    <p class="stack-label">{{ $group['label'] }}</p>
                    <ul class="stack-items">
                        @foreach ($group['items'] as $item)
                            <li>{{ $item }}</li>
                        @endforeach
                    </ul>
                </div>
            @endforeach
        </div>
    </section>

    {{-- PROJECTS --}}
    <section id="proyek" class="section wrap">
        <p class="section-label">03 — Proyek</p>
        <div class="project-grid">
            @foreach ($projects as $project)
                <article class="project-card">
                    <span class="corner corner-tl"></span><span class="corner corner-br"></span>
                    <p class="project-code">{{ $project['code'] }}</p>
                    <h3 class="project-title">{{ $project['title'] }}</h3>
                    <p class="project-desc">{{ $project['desc'] }}</p>
                    <ul class="project-tags">
                        @foreach ($project['tags'] as $tag)
                            <li>{{ $tag }}</li>
                        @endforeach
                    </ul>
                </article>
            @endforeach
        </div>
    </section>

    {{-- CONTACT --}}
    <section id="kontak" class="section wrap contact-section">
        <p class="section-label">04 — Kontak</p>
        <h2 class="contact-title">Ada proyek yang perlu backend yang solid?</h2>
        <p class="contact-text">Kirim email atau mampir ke salah satu kanal di bawah — biasanya saya balas dalam 1x24 jam.</p>
        <div class="contact-links">
            <a href="mailto:{{ $profile['email'] }}" class="btn btn-primary">{{ $profile['email'] }}</a>
            <a href="{{ $profile['github'] }}" target="_blank" rel="noopener" class="btn btn-ghost">GitHub</a>
            <a href="{{ $profile['linkedin'] }}" target="_blank" rel="noopener" class="btn btn-ghost">LinkedIn</a>
        </div>
    </section>

</main>

<footer class="site-footer">
    <div class="wrap footer-inner">
        <span>&copy; {{ date('Y') }} {{ $profile['name'] }}</span>
        <span>Dibangun dengan Laravel 12</span>
    </div>
</footer>

@endsection
