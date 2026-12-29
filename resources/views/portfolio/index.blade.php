<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#061b4c">
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}?v={{ filemtime(public_path('favicon.png')) }}">
    <title>{{ $profile->name ?? 'Neoverse' }} — Portofolio</title>
    <meta name="description" content="{{ $profile->bio ?? 'Portofolio dan profil profesional.' }}">
    <script>document.documentElement.classList.add('has-home-loader', 'page-transitions');</script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Exo+2:ital,wght@0,400;0,500;0,600;0,700;0,800;0,900;1,600;1,700;1,800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/portfolio.css') }}?v={{ filemtime(public_path('css/portfolio.css')) }}">
    <script src="{{ asset('js/portfolio-games.js') }}" defer></script>
    <script src="{{ asset('js/home-loader.js') }}?v={{ filemtime(public_path('js/home-loader.js')) }}" defer></script>
    <script src="{{ asset('js/page-transitions.js') }}" defer></script>
</head>
<body class="home-page">
<div class="home-loader" id="homeLoader" role="status" aria-label="Memuat portofolio">
    <div class="home-loader-card">
        <img class="home-loader-logo" src="{{ asset('storage/logo/Neoverse%20No%20Bg.png') }}" alt="Neoverse">
        <p class="home-loader-kicker">Portofolio personal</p>
        <h1 class="home-loader-title">Menyiapkan pengalaman Anda</h1>
        <div class="connection-meter">
            <div class="connection-meter-heading"><span>Koneksi jaringan</span><strong id="connectionValue">Memeriksa...</strong></div>
            <div class="connection-meter-track"><span class="connection-meter-fill" id="connectionFill" role="meter" aria-label="Kecepatan koneksi" aria-valuemin="0" aria-valuemax="25"></span></div>
            <small class="connection-meter-note" id="connectionNote">Mengukur koneksi browser...</small>
        </div>
        <p class="home-loader-footnote">Tampilan akan terbuka setelah halaman siap.</p>
    </div>
</div>
<nav class="nav site-nav">
    <a class="brand" href="{{ route('home') }}"><img class="brand-logo" src="{{ asset('storage/logo/Neoverse%20No%20Bg.png') }}" alt="Neoverse"></a>
    <button class="nav-toggle" type="button" aria-label="Buka navigasi" aria-expanded="false">☰</button>
    <div class="nav-links">
        <a class="active" href="#home">Beranda</a>
        <a href="#about">Tentang</a>
        <a href="#experience">Pengalaman</a>
        <a href="#projects">Proyek</a>
        <a href="#games">Mini Games</a>
        <a href="#contact">Kontak</a>
        <a href="{{ route('cv') }}" data-page-transition>CV</a>
        <a class="nav-admin" href="{{ route('admin.index') }}" data-page-transition>Admin</a>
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
                    <a class="button button-outline" href="{{ route('cv') }}" data-page-transition>Lihat CV</a>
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
                @forelse($profile->experiences->groupBy('organization') as $organization => $items)
                    <div class="journey-organization">
                        <h4 class="journey-organization-title">{{ $organization ?: 'Organisasi lain' }}</h4>
                        @foreach($items as $item)
                            <div class="journey-item">
                                <span class="journey-line"></span>
                                <div><small>{{ $item->period }}</small><h5>{{ $item->title }}</h5>@if($item->description)<p class="journey-description">{{ $item->description }}</p>@endif</div>
                            </div>
                        @endforeach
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
                            @if($project->demo_url)<a class="project-link-demo" href="{{ $project->demo_url }}" target="_blank" rel="noopener noreferrer">Demo <span>↗</span></a>@endif
                            @if($project->github_url)<a class="project-link-source" href="{{ $project->github_url }}" target="_blank" rel="noopener noreferrer">Source <span>↗</span></a>@endif
                        </div>
                    </div>
                </article>
            @empty
                <p class="muted">Proyek akan segera ditambahkan.</p>
            @endforelse
        </div>
    </section>

    <section class="section games-section" id="games">
        <div class="section-heading reveal">
            <p class="eyebrow">04 — Istirahat sejenak</p>
            <h2>Mini games<br><span>siap dimainkan.</span></h2>
            <p class="games-intro">Coba tantangan singkat berikut. Semoga menyenangkan!</p>
        </div>
        <div class="games-grid">
            <article class="mini-game-card reveal">
                <header class="mini-game-heading"><h3>🚀 Flappy Bird</h3><p>Terbang melewati rintangan.</p></header>
                <div class="mini-game-board flappy-board" id="flappyGame" role="button" tabindex="0" aria-label="Area permainan Flappy Bird, klik atau tekan spasi untuk terbang">
                    <span class="flappy-bird" id="flappyBird" aria-hidden="true">🚀</span>
                    <span class="game-hint" id="flappyMessage">Tekan Mainkan, lalu klik area ini untuk terbang.</span>
                </div>
                <div class="mini-game-controls"><button class="button button-primary" type="button" id="flappyStart">Mainkan</button><span>Skor <strong id="flappyScore">0</strong></span></div>
            </article>
            <article class="mini-game-card reveal">
                <header class="mini-game-heading"><h3>⚡ Click Speed</h3><p>Klik sebanyak mungkin dalam 10 detik.</p></header>
                <div class="mini-game-board click-board" id="clickGame" role="button" tabindex="0" aria-label="Klik untuk menambah skor">
                    <strong class="click-counter" id="clickCounter">0</strong><span>klik</span>
                    <span class="game-timer" id="clickTimer">10 dtk</span>
                    <span class="game-hint" id="clickMessage">Tekan Mainkan untuk mulai.</span>
                </div>
                <div class="mini-game-controls"><button class="button button-primary" type="button" id="clickStart">Mainkan</button><span>Rekor <strong id="clickScore">0</strong></span></div>
            </article>
            <article class="mini-game-card reveal">
                <header class="mini-game-heading"><h3>🎯 Tap the Ball</h3><p>Kejar bola yang terus berpindah.</p></header>
                <div class="mini-game-board ball-board" id="ballGame">
                    <button class="moving-ball" id="ballTarget" type="button" aria-label="Ketuk bola">●</button>
                    <span class="game-timer" id="ballTimer">20 dtk</span>
                    <span class="game-hint" id="ballMessage">Tekan Mainkan untuk mulai.</span>
                </div>
                <div class="mini-game-controls"><button class="button button-primary" type="button" id="ballStart">Mainkan</button><span>Skor <strong id="ballScore">0</strong></span></div>
            </article>
            <article class="mini-game-card reveal">
                <header class="mini-game-heading"><h3>🧠 Memory Match</h3><p>Temukan semua pasangan sebelum waktu habis.</p></header>
                <div class="memory-board" id="memoryGame" aria-label="Kartu permainan memori"></div>
                <div class="mini-game-controls"><button class="button button-primary" type="button" id="memoryStart">Mulai / ulangi</button><span><span id="memoryTimer">60 dtk</span> · <strong id="memoryScore">0/8</strong></span></div>
            </article>
            <article class="mini-game-card reveal">
                <header class="mini-game-heading"><h3>🎨 Simon Says</h3><p>Ulangi urutan warna yang muncul.</p></header>
                <div class="simon-board" id="simonGame">
                    <button type="button" class="simon-tile simon-red" data-color="red" aria-label="Merah"></button>
                    <button type="button" class="simon-tile simon-blue" data-color="blue" aria-label="Biru"></button>
                    <button type="button" class="simon-tile simon-green" data-color="green" aria-label="Hijau"></button>
                    <button type="button" class="simon-tile simon-yellow" data-color="yellow" aria-label="Kuning"></button>
                    <span class="game-hint" id="simonMessage">Mulai untuk melihat urutan.</span>
                </div>
                <div class="mini-game-controls"><button class="button button-primary" type="button" id="simonStart">Mainkan</button><span>Level <strong id="simonScore">0</strong></span></div>
            </article>
            <article class="mini-game-card reveal">
                <header class="mini-game-heading"><h3>⏱ Reaction Time</h3><p>Klik secepat mungkin saat area berubah biru.</p></header>
                <button class="mini-game-board reaction-board" id="reactionGame" type="button" aria-label="Area tes reaksi">
                    <span id="reactionMessage">Tekan Mulai dan tunggu warna berubah.</span>
                </button>
                <div class="mini-game-controls"><button class="button button-primary" type="button" id="reactionStart">Mulai</button><span>Terbaik <strong id="reactionScore">—</strong></span></div>
            </article>
        </div>
    </section>

    @php
        $contact = $profile->contact;
        $contactEmail = $contact?->email ?: $profile->email;
        $contactPhone = $contact?->phone ?: $profile->phone;
        $contactAddress = collect([$contact?->address, $contact?->city])->filter()->implode(', ') ?: $profile->location;
        $website = trim((string) ($contact?->website ?? ''));
        $websiteUrl = $website === '' ? null : (preg_match('/^https?:\/\//i', $website) ? $website : 'https://'.$website);
        $whatsapp = trim((string) ($contact?->whatsapp ?? ''));
        $whatsappUrl = $whatsapp === '' ? null : (preg_match('/^https?:\/\//i', $whatsapp) ? $whatsapp : 'https://wa.me/'.preg_replace('/\D+/', '', $whatsapp));
        $mapUrl = $contactAddress ? 'https://www.google.com/maps/search/?api=1&query='.rawurlencode($contactAddress) : null;
        $contactPhoto = $profile->photos->last()?->path ?? $profile->photo ?? $profile->avatar;
        $socialLinks = [
            ['name' => 'LinkedIn', 'value' => $contact?->linkedin, 'prefix' => 'https://www.linkedin.com/in/'],
            ['name' => 'GitHub', 'value' => $contact?->github, 'prefix' => 'https://github.com/'],
            ['name' => 'X', 'value' => $contact?->twitter, 'prefix' => 'https://x.com/'],
            ['name' => 'Instagram', 'value' => $contact?->instagram, 'prefix' => 'https://instagram.com/'],
            ['name' => 'Facebook', 'value' => $contact?->facebook, 'prefix' => 'https://facebook.com/'],
            ['name' => 'TikTok', 'value' => $contact?->tiktok, 'prefix' => 'https://www.tiktok.com/@'],
            ['name' => 'YouTube', 'value' => $contact?->youtube, 'prefix' => 'https://youtube.com/'],
        ];
    @endphp
    <section class="section contact-section" id="contact">
        <div class="section-heading reveal">
            <p class="eyebrow">05 — Mari terhubung</p>
            <h2>Punya ide menarik?<br><span>Mari kita bicarakan.</span></h2>
            <p class="contact-intro">Terbuka untuk berdiskusi, berkolaborasi, atau sekadar menyapa.</p>
        </div>
        <div class="contact-layout">
            <div class="contact-card reveal">
                @if($contactEmail)
                    <a class="contact-detail" href="mailto:{{ $contactEmail }}"><span class="contact-icon">@</span><span><small>Email</small><strong>{{ $contactEmail }}</strong></span></a>
                @endif
                @if($contactPhone)
                    <a class="contact-detail" href="tel:{{ preg_replace('/[^0-9+]/', '', $contactPhone) }}"><span class="contact-icon">☎</span><span><small>Telepon</small><strong>{{ $contactPhone }}</strong></span></a>
                @endif
                @if($whatsappUrl)
                    <a class="contact-detail" href="{{ $whatsappUrl }}" target="_blank" rel="noopener noreferrer"><span class="contact-icon">↗</span><span><small>WhatsApp</small><strong>{{ $whatsapp }}</strong></span></a>
                @endif
                @if($contactAddress)
                    <a class="contact-detail" href="{{ $mapUrl }}" target="_blank" rel="noopener noreferrer"><span class="contact-icon">⌖</span><span><small>Lokasi</small><strong>{{ $contactAddress }}</strong></span></a>
                @endif
                @if($websiteUrl)
                    <a class="contact-detail" href="{{ $websiteUrl }}" target="_blank" rel="noopener noreferrer"><span class="contact-icon">◎</span><span><small>Website</small><strong>{{ $website }}</strong></span></a>
                @endif
                <div class="contact-socials">
                    <h3>Temukan saya di</h3>
                    <div class="social-links">
                        @foreach($socialLinks as $social)
                            @if($social['value'])
                                @php
                                    $socialValue = trim($social['value']);
                                    $socialUrl = preg_match('/^https?:\/\//i', $socialValue)
                                        ? $socialValue
                                        : $social['prefix'].ltrim($socialValue, '@');
                                @endphp
                                <a class="social-link" href="{{ $socialUrl }}" target="_blank" rel="noopener noreferrer" aria-label="{{ $social['name'] }}" title="{{ $social['name'] }}">{{ $social['name'] }}</a>
                            @endif
                        @endforeach
                    </div>
                </div>
            </div>
            <aside class="contact-portrait reveal">
                @if($contactPhoto)
                    <img src="{{ asset($contactPhoto) }}" alt="Foto {{ $profile->name }}" loading="lazy">
                @else
                    <span>NEOVERSE</span>
                @endif
                <div class="contact-portrait-caption"><strong>{{ $profile->name }}</strong><span>{{ $profile->job }}</span></div>
            </aside>
        </div>
    </section>
</main>
<footer class="site-footer">
    <a class="brand" href="{{ route('home') }}"><img class="brand-logo" src="{{ asset('storage/logo/Neoverse%20No%20Bg.png') }}" alt="Neoverse"></a>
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
