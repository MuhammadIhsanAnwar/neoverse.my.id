<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#07192c">
    <title>{{ $profile->name ?? 'Neoverse' }} — Portofolio</title>
    <meta name="description" content="{{ $profile->bio ?? 'Portofolio dan profil profesional.' }}">
    <link rel="stylesheet" href="{{ asset('css/portfolio.css') }}">
</head>
<body class="home-page">
<nav class="nav site-nav">
    <a class="brand" href="{{ route('home') }}">NEOVERSE<span>.</span></a>
    <button class="nav-toggle" type="button" aria-label="Buka navigasi" aria-expanded="false">☰</button>
    <div class="nav-links">
        <a class="active" href="#home">Beranda</a>
        <a href="#about">Tentang</a>
        <a href="#experience">Pengalaman</a>
        <a href="#projects">Proyek</a>
        <a href="{{ route('cv') }}">CV</a>
        <a class="nav-admin" href="{{ route('admin.index') }}">Admin</a>
    </div>
</nav>
<main>
    <section class="hero home-hero" id="home">
        <div class="hero-glow hero-glow-one"></div>
        <div class="hero-glow hero-glow-two"></div>
        <div class="hero-inner home-hero-inner">
            <div class="hero-copy reveal">
                <p class="eyebrow hero-eyebrow"><span class="status-dot"></span> PORTOFOLIO · {{ $profile->location }}</p>
                <h1>Halo, saya<br><span>{{ $profile->name }}</span></h1>
                <p class="role">{{ $profile->job }}</p>
                <p class="bio">{{ $profile->bio }}</p>
                <div class="hero-actions">
                    <a class="button button-primary" href="#projects">Jelajahi proyek <span aria-hidden="true">↗</span></a>
                    <a class="button button-outline" href="{{ route('cv') }}">Lihat CV</a>
                </div>
                <div class="hero-stats">
                    <div><strong>{{ $projects->count() }}</strong><span>Proyek</span></div>
                    <div><strong>{{ $profile->skills->count() }}</strong><span>Keahlian</span></div>
                    <div><strong>{{ $profile->experiences->count() }}</strong><span>Pengalaman</span></div>
                </div>
            </div>
            <div class="hero-visual reveal">
                <div class="hero-orbit orbit-one"></div>
                <div class="hero-orbit orbit-two"></div>
                <div class="hero-photo">
                    <img src="{{ asset($profile->avatar ?? 'storage/portfolio/fotoprofil.png') }}" alt="Foto {{ $profile->name }}">
                </div>
                <div class="float-card float-card-top"><span class="float-icon">✦</span><div><strong>Web developer</strong><small>Building useful things</small></div></div>
                <div class="float-card float-card-bottom"><span class="float-icon code-icon">&lt;/&gt;</span><div><strong>Always learning</strong><small>Curiosity in progress</small></div></div>
            </div>
        </div>
        <a class="scroll-cue" href="#about"><span></span> Scroll untuk mengenal saya</a>
    </section>

    <section class="section about-section" id="about">
        <div class="section-heading reveal">
            <p class="eyebrow">01 — Tentang saya</p>
            <h2>Mengubah ide menjadi<br><span>pengalaman digital.</span></h2>
        </div>
        <div class="about-grid">
            <article class="about-copy reveal">
                <p>{{ $profile->about }}</p>
                <a class="text-link" href="{{ route('cv') }}">Selengkapnya di CV <span aria-hidden="true">→</span></a>
            </article>
            <article class="education-panel reveal">
                <h3>Pendidikan</h3>
                @forelse($profile->education as $item)
                    <div class="education-item">
                        <span class="education-mark">{{ $loop->iteration < 10 ? '0'.$loop->iteration : $loop->iteration }}</span>
                        <div><strong>{{ $item->institution }}</strong><span>{{ $item->level }}</span></div>
                        <small>{{ $item->period }}</small>
                    </div>
                @empty
                    <p class="muted">Data pendidikan akan segera diperbarui.</p>
                @endforelse
            </article>
        </div>
        <div class="skills-panel reveal">
            <div><p class="eyebrow">Toolkit</p><h3>Keahlian yang saya gunakan</h3></div>
            <div class="tags skill-tags">
                @foreach($profile->skills as $skill)
                    <span>{{ $skill->name }}</span>
                @endforeach
            </div>
        </div>
    </section>

    <section class="section experience-section" id="experience">
        <div class="section-heading reveal">
            <p class="eyebrow">02 — Perjalanan</p>
            <h2>Pengalaman &<br><span>pencapaian.</span></h2>
        </div>
        <div class="journey-grid">
            <article class="journey-panel reveal">
                <h3>Pengalaman organisasi</h3>
                @forelse($profile->experiences as $item)
                    <div class="journey-item">
                        <span class="journey-line"></span>
                        <div><small>{{ $item->period }}</small><h4>{{ $item->title }}</h4><p>{{ $item->organization }}</p>@if($item->description)<p class="journey-description">{{ $item->description }}</p>@endif</div>
                    </div>
                @empty
                    <p class="muted">Pengalaman akan segera diperbarui.</p>
                @endforelse
            </article>
            <article class="achievement-panel reveal">
                <h3>Pencapaian</h3>
                @forelse($profile->achievements as $item)
                    <div class="achievement-item">
                        <span class="achievement-star">✦</span>
                        <div><strong>{{ $item->title }}</strong><span>{{ $item->issuer }}@if($item->period) · {{ $item->period }}@endif</span></div>
                    </div>
                @empty
                    <p class="muted">Pencapaian akan segera diperbarui.</p>
                @endforelse
            </article>
        </div>
    </section>

    <section class="section projects-section" id="projects">
        <div class="section-heading projects-heading reveal">
            <div><p class="eyebrow">03 — Karya pilihan</p><h2>Proyek yang<br><span>pernah saya bangun.</span></h2></div>
            <span class="project-count">{{ str_pad((string) $projects->count(), 2, '0', STR_PAD_LEFT) }} KARYA</span>
        </div>
        <div class="project-grid">
            @forelse($projects as $project)
                <article class="project-card reveal">
                    <a class="project-image" href="{{ $project->demo_url ?: ($project->github_url ?: '#') }}" @if($project->demo_url || $project->github_url) target="_blank" rel="noopener noreferrer" @endif>
                        @if($project->image)
                            <img src="{{ asset($project->image) }}" alt="Tampilan {{ $project->title }}" loading="lazy">
                        @else
                            <span class="project-image-placeholder">N.</span>
                        @endif
                        <span class="project-arrow" aria-hidden="true">↗</span>
                    </a>
                    <div class="project-body">
                        <div class="project-title-line"><h3>{{ $project->title }}</h3>@if($project->is_featured)<span class="featured-badge">Pilihan</span>@endif</div>
                        <p>{{ $project->description }}</p>
                        <div class="tags project-tags">
                            @foreach($project->techStacks as $tech)
                                <span>{{ $tech->name }}</span>
                            @endforeach
                        </div>
                        <div class="project-links">
                            @if($project->demo_url)<a href="{{ $project->demo_url }}" target="_blank" rel="noopener noreferrer">Demo <span>↗</span></a>@endif
                            @if($project->github_url)<a href="{{ $project->github_url }}" target="_blank" rel="noopener noreferrer">Source <span>↗</span></a>@endif
                        </div>
                    </div>
                </article>
            @empty
                <p class="muted">Proyek akan segera ditambahkan.</p>
            @endforelse
        </div>
    </section>

    <section class="contact-section reveal" id="contact">
        <div>
            <p class="eyebrow">04 — Mari terhubung</p>
            <h2>Punya ide menarik?<br><span>Mari kita bicarakan.</span></h2>
        </div>
        <div class="contact-actions">
            @if($profile->contact?->email)
                <a class="button button-primary" href="mailto:{{ $profile->contact->email }}">Hubungi saya <span>↗</span></a>
            @endif
            @if($profile->contact?->github)
                <a class="button button-outline" href="{{ $profile->contact->github }}" target="_blank" rel="noopener noreferrer">GitHub <span>↗</span></a>
            @endif
        </div>
    </section>
</main>
<footer class="site-footer">
    <a class="brand" href="{{ route('home') }}">NEOVERSE<span>.</span></a>
    <p>&copy; {{ date('Y') }} {{ $profile->name }}. Dibuat dengan rasa ingin tahu.</p>
    <a href="#home">Kembali ke atas ↑</a>
</footer>
<script>
const navToggle = document.querySelector('.nav-toggle');
const navLinks = document.querySelector('.nav-links');
navToggle?.addEventListener('click', () => {
    const expanded = navToggle.getAttribute('aria-expanded') === 'true';
    navToggle.setAttribute('aria-expanded', String(!expanded));
    navLinks.classList.toggle('nav-open', !expanded);
});
navLinks?.querySelectorAll('a').forEach(link => link.addEventListener('click', () => {
    navLinks.classList.remove('nav-open');
    navToggle?.setAttribute('aria-expanded', 'false');
}));
if ('IntersectionObserver' in window && !window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
    const observer = new IntersectionObserver(entries => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('is-visible');
                observer.unobserve(entry.target);
            }
        });
    }, {threshold: 0.12});
    document.querySelectorAll('.reveal').forEach(element => observer.observe(element));
} else {
    document.querySelectorAll('.reveal').forEach(element => element.classList.add('is-visible'));
}
</script>
</body>
</html>
