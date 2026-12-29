<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#075ee8">
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}?v={{ filemtime(public_path('favicon.png')) }}">
    <title>CV - {{ $profile->name ?? 'Neoverse' }}</title>
    <script>document.documentElement.classList.add('page-transitions');</script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Exo+2:ital,wght@0,400;0,500;0,600;0,700;0,800;0,900;1,600;1,700;1,800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/portfolio.css') }}?v={{ filemtime(public_path('css/portfolio.css')) }}">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js" defer></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js" defer></script>
    <script src="{{ asset('js/cv-export.js') }}" defer></script>
    <script src="{{ asset('js/page-transitions.js') }}" defer></script>
</head>
<body class="cv-page">
<nav class="nav site-nav">
    <a class="brand" href="{{ route('home') }}"><img class="brand-logo" src="{{ asset('storage/logo/Neoverse%20No%20Bg.png') }}" alt="Neoverse"></a>
    <button class="nav-toggle" type="button" aria-label="Buka navigasi" aria-expanded="false"><svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M4 6h16M4 12h16M4 18h16"/></svg></button>
    <div class="nav-links">
        <a href="{{ route('home') }}#home">Beranda</a>
        <a href="{{ route('home') }}#about">Tentang</a>
        <a href="{{ route('home') }}#experience">Pengalaman</a>
        <a href="{{ route('home') }}#projects">Proyek</a>
        <a href="{{ route('home') }}#games">Mini Games</a>
        <a href="{{ route('home') }}#contact">Kontak</a>
        <a class="active" href="{{ route('cv') }}">CV</a>
        <a class="nav-admin" href="{{ route('admin.index') }}" data-page-transition>Admin</a>
    </div>
</nav>
<div class="cv-export-toolbar" aria-label="Unduh CV">
    <button class="button button-primary" type="button" data-cv-export="png">Unduh PNG</button>
    <button class="button button-primary" type="button" data-cv-export="jpg">Unduh JPG</button>
    <button class="button button-primary" type="button" data-cv-export="pdf">Unduh PDF</button>
    <span id="cvExportStatus" class="cv-export-status" aria-live="polite"></span>
</div>
<main class="cv-shell" id="cvDocument">
    <aside class="cv-sidebar">
        <img src="{{ asset($profile->avatar ?? 'storage/profile-photos/fotoprofil.png') }}" alt="{{ $profile->name }}">
        <h1>{{ $profile->name }}</h1>
        <p>{{ $profile->job }}</p>
        <div class="cv-contact">
            <span>{{ $profile->email }}</span>
            @if($profile->phone)<span>{{ $profile->phone }}</span>@endif
            @if($profile->location)<span>{{ $profile->location }}</span>@endif
        </div>
    </aside>
    <section class="cv-content">
        <h2>Tentang Saya</h2>
        <p>{{ $profile->about }}</p>
        <h2>Pendidikan</h2>
        @foreach($profile->education->sortByDesc('sort_order') as $item)
            <div class="cv-entry"><strong>{{ $item->level }} - {{ $item->institution }}</strong><span>{{ $item->period }}</span></div>
        @endforeach
        <h2>Keahlian</h2>
        <div class="tags">@foreach($profile->skills->sortByDesc('sort_order') as $skill)<span>{{ $skill->name }}</span>@endforeach</div>
        <h2>Pengalaman Organisasi</h2>
        @foreach($profile->experiences->groupBy('organization')->reverse() as $organization => $items)
            <section class="cv-organization">
                <h3>{{ $organization }}</h3>
                @foreach($items->sortByDesc('sort_order') as $item)
                    <div class="cv-entry">
                        <strong>{{ $item->title }}</strong>
                        <span>{{ $item->period }}</span>
                        @if($item->description)<p>{{ $item->description }}</p>@endif
                    </div>
                @endforeach
            </section>
        @endforeach
        <h2>Prestasi</h2>
        @foreach($profile->achievements->sortByDesc('sort_order') as $item)
            <div class="cv-entry"><strong>{{ $item->title }}</strong><span>{{ $item->issuer }} {{ $item->period }}</span></div>
        @endforeach
    </section>
</main>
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
</script>
</body>
</html>
