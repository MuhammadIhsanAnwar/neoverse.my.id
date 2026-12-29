<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#075ee8">
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}?v={{ filemtime(public_path('favicon.png')) }}">
    <title>{{ ucfirst($page) }} — Admin Neoverse</title>
    <script>document.documentElement.classList.add('page-transitions');</script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Exo+2:ital,wght@0,400;0,500;0,600;0,700;0,800;0,900;1,600;1,700;1,800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/portfolio.css') }}?v={{ filemtime(public_path('css/portfolio.css')) }}">
    <script src="{{ asset('js/page-transitions.js') }}" defer></script>
</head>
<body class="admin-page">
    @php
        $pageTitles = [
            'dashboard' => 'Ringkasan',
            'profile' => 'Profil',
            'content' => 'Pendidikan & konten',
            'contact' => 'Kontak',
            'projects' => 'Proyek',
        ];
    @endphp
    <header class="admin-topbar">
        <a class="brand" href="{{ route('home') }}" data-page-transition><img class="brand-logo" src="{{ asset('storage/logo/Neoverse%20No%20Bg.png') }}" alt="Neoverse"><small>ADMIN</small></a>
        <div class="admin-top-actions">
            <a class="button button-quiet" href="{{ route('home') }}" target="_blank" rel="noopener">Lihat website</a>
            <form method="POST" action="{{ route('admin.logout') }}">@csrf<button class="button button-quiet" type="submit">Keluar</button></form>
        </div>
    </header>
    <main class="admin-layout">
        <aside class="admin-sidebar" aria-label="Menu admin">
            <p class="eyebrow">Pengelolaan</p>
            @foreach($pageTitles as $routePage => $title)
                <a href="{{ $routePage === 'dashboard' ? route('admin.index') : route('admin.'.$routePage) }}" @class(['active' => $page === $routePage]) @if($page === $routePage) aria-current="page" @endif>{{ $title }}</a>
            @endforeach
            <div class="sidebar-note">Setiap menu memiliki halamannya sendiri. Perubahan disimpan ke database.</div>
        </aside>
        <div class="admin-main">
            @if(session('status'))
                <div class="admin-alert success-alert">{{ session('status') }}</div>
            @endif
            @if($errors->any())
                <div class="admin-alert error-alert">
                    <strong>Periksa data berikut:</strong>
                    <ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
                </div>
            @endif

            @if($page === 'dashboard')
                <section class="admin-section">
                    <div class="admin-section-heading"><div><p class="eyebrow">Panel admin</p><h1>Ringkasan</h1><p>Pilih menu untuk mengelola bagian situs yang ingin diperbarui.</p></div></div>
                    <div class="admin-dashboard-grid">
                        <a class="admin-dashboard-card" href="{{ route('admin.profile') }}"><span>Profil</span><strong>{{ $profile->name }}</strong><small>Identitas, foto, dan bio</small></a>
                        <a class="admin-dashboard-card" href="{{ route('admin.content') }}"><span>Konten</span><strong>{{ $profile->education->count() + $profile->skills->count() + $profile->experiences->count() + $profile->achievements->count() }}</strong><small>Pendidikan, keahlian, pengalaman, prestasi</small></a>
                        <a class="admin-dashboard-card" href="{{ route('admin.contact') }}"><span>Kontak</span><strong>{{ $profile->contact?->email ?? $profile->email }}</strong><small>Informasi dan media sosial</small></a>
                        <a class="admin-dashboard-card" href="{{ route('admin.projects') }}"><span>Proyek</span><strong>{{ $projectCount }}</strong><small>Proyek yang tampil di beranda</small></a>
                    </div>
                </section>
            @elseif($page === 'profile')
                <section class="admin-section">
                    <div class="admin-section-heading"><div><p class="eyebrow">Identitas</p><h1>Profil beranda</h1><p>Informasi utama yang tampil pada bagian pembuka beranda.</p></div></div>
                    <form class="admin-card admin-form-grid" method="POST" action="{{ route('admin.profile.update') }}" enctype="multipart/form-data">
                        @csrf @method('PUT')
                        <label>Nama lengkap<input name="name" value="{{ old('name', $profile->name) }}" required maxlength="255"></label>
                        <label>Jabatan / peran<input name="job" value="{{ old('job', $profile->job) }}" required maxlength="255"></label>
                        <label>Email<input type="email" name="email" value="{{ old('email', $profile->email) }}" required></label>
                        <label>Telepon<input name="phone" value="{{ old('phone', $profile->phone) }}"></label>
                        <label class="full-field">Lokasi<input name="location" value="{{ old('location', $profile->location) }}"></label>
                        <label class="full-field">Bio singkat<textarea name="bio" rows="3" required>{{ old('bio', $profile->bio) }}</textarea></label>
                        <label class="full-field">Tentang saya<textarea name="about" rows="5" required>{{ old('about', $profile->about) }}</textarea></label>
                        <label>Foto avatar<input type="file" name="avatar" accept="image/jpeg,image/png,image/webp"><small>JPG, PNG, atau WebP, maks. 5 MB.</small></label>
                        <label>Foto profil kedua<input type="file" name="photo" accept="image/jpeg,image/png,image/webp"><small>JPG, PNG, atau WebP, maks. 5 MB.</small></label>
                        <div class="admin-form-footer"><button class="button button-primary" type="submit">Simpan profil</button></div>
                    </form>
                </section>
            @elseif($page === 'content')
                <section class="admin-section">
                    <div class="admin-section-heading"><div><p class="eyebrow">Konten</p><h1>Pendidikan & konten</h1><p>Satu baris untuk setiap item. Kolom dipisahkan dengan tanda <code>|</code>.</p></div></div>
                    <form class="admin-card admin-form-grid" method="POST" action="{{ route('admin.content.update') }}">
                        @csrf @method('PUT')
                        <label>Pendidikan<textarea name="education_text" rows="5" placeholder="S1 | Universitas | 2025 - sekarang">{{ old('education_text', $profile->education->map(fn ($item) => "{$item->level} | {$item->institution} | {$item->period}")->implode("\n")) }}</textarea><small>Format: jenjang | institusi | periode</small></label>
                        <label>Keahlian<textarea name="skills_text" rows="5" placeholder="Laravel">{{ old('skills_text', $profile->skills->pluck('name')->implode("\n")) }}</textarea><small>Satu keahlian per baris</small></label>
                        <label>Pengalaman organisasi<textarea name="experiences_text" rows="7" placeholder="Organisasi | kegiatan/peran | periode | deskripsi">{{ old('experiences_text', $profile->experiences->map(fn ($item) => "{$item->organization} | {$item->title} | {$item->period} | {$item->description}")->implode("\n")) }}</textarea><small>Format: organisasi | kegiatan/peran | periode | deskripsi</small></label>
                        <label>Prestasi<textarea name="achievements_text" rows="7" placeholder="Nama prestasi | penyelenggara | tahun">{{ old('achievements_text', $profile->achievements->map(fn ($item) => "{$item->title} | {$item->issuer} | {$item->period}")->implode("\n")) }}</textarea><small>Format: prestasi | penyelenggara | tahun</small></label>
                        <div class="admin-form-footer"><button class="button button-primary" type="submit">Simpan pendidikan & konten</button></div>
                    </form>
                </section>
            @elseif($page === 'contact')
                <section class="admin-section">
                    <div class="admin-section-heading"><div><p class="eyebrow">Kanal komunikasi</p><h1>Kontak & media sosial</h1><p>Kelola informasi yang tampil di bagian kontak beranda.</p></div></div>
                    <form class="admin-card admin-form-grid" method="POST" action="{{ route('admin.contact.update') }}">
                        @csrf @method('PUT')
                        @foreach([
                            'email' => 'Email',
                            'phone' => 'Telepon',
                            'website' => 'Website',
                            'address' => 'Alamat',
                            'city' => 'Kota / provinsi',
                            'whatsapp' => 'WhatsApp',
                            'linkedin' => 'LinkedIn',
                            'github' => 'GitHub',
                            'twitter' => 'X / Twitter',
                            'instagram' => 'Instagram',
                            'facebook' => 'Facebook',
                            'tiktok' => 'TikTok',
                            'youtube' => 'YouTube',
                        ] as $field => $label)
                            <label>{{ $label }}<input name="contact[{{ $field }}]" value="{{ old('contact.'.$field, $profile->contact?->{$field}) }}"></label>
                        @endforeach
                        <div class="admin-form-footer"><button class="button button-primary" type="submit">Simpan kontak</button></div>
                    </form>
                </section>
            @elseif($page === 'projects')
                <section class="admin-section">
                    <div class="admin-section-heading"><div><p class="eyebrow">Portofolio</p><h1>{{ $editingProject ? 'Ubah proyek' : 'Proyek' }}</h1><p>Proyek yang disimpan akan langsung tersedia pada bagian portofolio beranda.</p></div></div>
                    <form class="admin-card admin-form-grid" method="POST" action="{{ route('admin.projects.save') }}" enctype="multipart/form-data">
                        @csrf
                        @if($editingProject)<input type="hidden" name="project_id" value="{{ $editingProject->id }}">@endif
                        <label>Nama proyek<input name="title" value="{{ old('title', $editingProject?->title) }}" required></label>
                        <label>Urutan tampil<input type="number" name="sort_order" min="0" value="{{ old('sort_order', $editingProject?->sort_order ?? $projects->count()) }}" required></label>
                        <label class="full-field">Deskripsi<textarea name="description" rows="3">{{ old('description', $editingProject?->description) }}</textarea></label>
                        <label>Link demo<input type="url" name="demo_url" value="{{ old('demo_url', $editingProject?->demo_url) }}" placeholder="https://"></label>
                        <label>Link GitHub<input type="url" name="github_url" value="{{ old('github_url', $editingProject?->github_url) }}" placeholder="https://"></label>
                        <label class="full-field">Teknologi<input name="tech_stack" value="{{ old('tech_stack', $editingProject?->techStacks->pluck('name')->implode(', ')) }}" placeholder="Laravel, PHP, MySQL"><small>Pisahkan dengan koma.</small></label>
                        <label>Gambar proyek<input type="file" name="image" accept="image/jpeg,image/png,image/webp"><small>JPG, PNG, atau WebP, maks. 5 MB.</small></label>
                        <label class="checkbox-field"><input type="checkbox" name="is_featured" value="1" @checked(old('is_featured', $editingProject?->is_featured ?? false))> Tandai sebagai proyek unggulan</label>
                        <div class="admin-form-footer">
                            <button class="button button-primary" type="submit">{{ $editingProject ? 'Simpan perubahan' : 'Tambah proyek' }}</button>
                            @if($editingProject)<a class="button button-quiet" href="{{ route('admin.projects') }}">Batal mengubah</a>@endif
                        </div>
                    </form>
                    <div class="admin-project-list">
                        @foreach($projects as $project)
                            <article class="admin-project-row">
                                @if($project->image)<img src="{{ asset($project->image) }}" alt="" loading="lazy">@else<div class="admin-project-placeholder">N</div>@endif
                                <div class="admin-project-info"><strong>{{ $project->title }}</strong><span>Urutan {{ $project->sort_order }}@if($project->is_featured) · Unggulan @endif</span><small>{{ $project->techStacks->pluck('name')->implode(' · ') }}</small></div>
                                <div class="admin-row-actions">
                                    <a class="button button-quiet" href="{{ route('admin.projects', ['project' => $project->id]) }}">Ubah</a>
                                    <form method="POST" action="{{ route('admin.projects.delete', $project) }}" onsubmit="return confirm('Hapus proyek {{ addslashes($project->title) }}?')">
                                        @csrf @method('DELETE')
                                        <button class="button button-danger" type="submit">Hapus</button>
                                    </form>
                                </div>
                            </article>
                        @endforeach
                    </div>
                </section>
            @endif
        </div>
    </main>
</body>
</html>
