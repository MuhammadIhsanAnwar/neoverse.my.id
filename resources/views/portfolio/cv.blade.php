<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>CV - {{ $profile->name ?? 'Neoverse' }}</title>
    <link rel="stylesheet" href="{{ asset('css/portfolio.css') }}">
</head>
<body class="cv-page">
<nav class="nav">
    <a class="brand" href="{{ route('home') }}">MIA</a>
    <div class="nav-links"><a href="{{ route('home') }}">Home</a><a class="active" href="{{ route('cv') }}">CV</a></div>
</nav>
<main class="cv-shell">
    <aside class="cv-sidebar">
        <img src="{{ asset($profile->avatar ?? 'storage/portfolio/fotoprofil.png') }}" alt="{{ $profile->name }}">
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
        @foreach($profile->education as $item)
            <div class="cv-entry"><strong>{{ $item->level }} - {{ $item->institution }}</strong><span>{{ $item->period }}</span></div>
        @endforeach
        <h2>Keahlian</h2>
        <div class="tags">@foreach($profile->skills as $skill)<span>{{ $skill->name }}</span>@endforeach</div>
        <h2>Pengalaman Organisasi</h2>
        @foreach($profile->experiences as $item)
            <div class="cv-entry"><strong>{{ $item->title }} - {{ $item->organization }}</strong><span>{{ $item->period }}</span><p>{{ $item->description }}</p></div>
        @endforeach
        <h2>Prestasi</h2>
        @foreach($profile->achievements as $item)
            <div class="cv-entry"><strong>{{ $item->title }}</strong><span>{{ $item->issuer }} {{ $item->period }}</span></div>
        @endforeach
    </section>
</main>
</body>
</html>
