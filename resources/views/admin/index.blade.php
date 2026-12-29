<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#061b4c">
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}?v={{ filemtime(public_path('favicon.png')) }}">
    <title>Masuk Admin — Neoverse</title>
    <script>document.documentElement.classList.add('page-transitions');</script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Exo+2:ital,wght@0,400;0,500;0,600;0,700;0,800;0,900;1,600;1,700;1,800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/portfolio.css') }}?v={{ filemtime(public_path('css/portfolio.css')) }}">
    <script src="{{ asset('js/page-transitions.js') }}" defer></script>
</head>
<body class="admin-page">
    <main class="admin-login-wrap">
        <form class="admin-login card" method="POST" action="{{ route('admin.login') }}">
            @csrf
            <a class="brand" href="{{ route('home') }}" data-page-transition><img class="brand-logo" src="{{ asset('storage/logo/Neoverse%20No%20Bg.png') }}" alt="Neoverse"></a>
            <p class="eyebrow">Area terbatas</p>
            <h1>Masuk ke panel admin</h1>
            <p>Kelola profil, konten beranda, kontak, dan proyek dari halaman terpisah.</p>
            <label for="pin">PIN admin</label>
            <input id="pin" type="password" name="pin" autocomplete="current-password" required>
            @error('pin')<small class="form-error">{{ $message }}</small>@enderror
            <button class="button button-primary" type="submit">Masuk</button>
            <a class="text-link" href="{{ route('home') }}">Kembali ke beranda</a>
        </form>
    </main>
</body>
</html>
