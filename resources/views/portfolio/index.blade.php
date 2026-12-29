<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $profile->name ?? 'Neoverse' }}</title>
    <link rel="stylesheet" href="{{ asset('css/portfolio.css') }}">
</head>
<body>
<nav class="nav">
    <a class="brand" href="{{ route('home') }}">MIA</a>
    <div class="nav-links">
        <a class="active" href="{{ route('home') }}">Home</a>
        <a href="{{ route('cv') }}">CV</a>
    </div>
</nav>
<main>
    <section class="hero">
        <div class="hero-inner">
            <div class="avatar-ring">
                <img src="{{ asset($profile->avatar ?? 'storage/portfolio/fotoprofil.png') }}" alt="{{ $profile->name ?? 'Profil' }}">
            </div>
            <h1>{{ $profile->name ?? 'Muhammad Ihsan Anwar' }}</h1>
            <p class="role">{{ $profile->job ?? 'Mahasiswa' }}</p>
            <p class="bio">{{ $profile->bio ?? '' }}</p>
        </div>
    </section>

    <section class="section" id="profil">
        <div class="section-heading">
            <p class="eyebrow">Tentang Saya</p>
            <h2>Profil Profesional</h2>
        </div>
        <div class="profile-grid">
            <article class="card about-card">
                <span class="card-label">Tentang Saya</span>
                <p>{{ $profile->about ?? '' }}</p>
            </article>
            <article class="card">
                <span class="card-label">Pendidikan</span>
                <div class="timeline">
                    @foreach($profile->education as $item)
                        <div><strong>{{ $item->level }}</strong><span>{{ $item->institution }}</span><small>{{ $item->period }}</small></div>
                    @endforeach
                </div>
            </article>
            <article class="card">
                <span class="card-label">Keahlian</span>
                <div class="tags">
                    @foreach($profile->skills as $skill)
                        <span>{{ $skill->name }}</span>
                    @endforeach
                </div>
            </article>
            <article class="card">
                <span class="card-label">Pengalaman</span>
                <div class="timeline">
                    @foreach($profile->experiences as $item)
                        <div><strong>{{ $item->title }}</strong><span>{{ $item->organization }}</span><small>{{ $item->period }}</small></div>
                    @endforeach
                </div>
            </article>
            <article class="card">
                <span class="card-label">Prestasi</span>
                <div class="timeline">
                    @foreach($profile->achievements as $item)
                        <div><strong>{{ $item->title }}</strong><span>{{ $item->issuer }}</span><small>{{ $item->period }}</small></div>
                    @endforeach
                </div>
            </article>
            <article class="card photo-card">
                <img src="{{ asset($profile->photo ?? 'storage/portfolio/fotoprofil2.jpg') }}" alt="Foto profil">
            </article>
        </div>
    </section>

    <section class="section projects-section" id="proyek">
        <div class="section-heading">
            <p class="eyebrow">Portofolio</p>
            <h2>Proyek Pilihan</h2>
        </div>
        <div class="project-grid">
            @foreach($projects as $project)
                <article class="project-card">
                    @if($project->image)
                        <img src="{{ asset($project->image) }}" alt="{{ $project->title }}">
                    @endif
                    <div class="project-body">
                        <h3>{{ $project->title }}</h3>
                        <p>{{ $project->description }}</p>
                        <div class="tags">
                            @foreach($project->techStacks as $tech)
                                <span>{{ $tech->name }}</span>
                            @endforeach
                        </div>
                    </div>
                </article>
            @endforeach
        </div>
    </section>
</main>
<footer>
    <p>&copy; {{ date('Y') }} {{ $profile->name ?? 'Neoverse' }}</p>
</footer>
</body>
</html>
