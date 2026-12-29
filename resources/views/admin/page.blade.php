<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#061b4c">
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}?v={{ filemtime(public_path('favicon.png')) }}">
    <title>{{ ucfirst($page) }} — Admin Neoverse</title>
    <script>document.documentElement.classList.add('page-transitions');</script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Exo+2:ital,wght@0,400;0,500;0,600;0,700;0,800;0,900;1,600;1,700;1,800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/portfolio.css') }}?v={{ filemtime(public_path('css/portfolio.css')) }}">
    @if($page === 'content')
        <script src="{{ asset('js/admin-content.js') }}?v={{ filemtime(public_path('js/admin-content.js')) }}" defer></script>
    @endif
    @if($page === 'projects')
        <script src="{{ asset('js/admin-projects.js') }}?v={{ filemtime(public_path('js/admin-projects.js')) }}" defer></script>
    @endif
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
            <form method="POST" action="{{ route('admin.logout') }}">@csrf<button class="button button-quiet" type="submit">Keluar</button></form>
        </div>
    </header>
    <main class="admin-layout">
        <aside class="admin-sidebar" aria-label="Menu admin">
            <p class="eyebrow">Pengelolaan</p>
            @foreach($pageTitles as $routePage => $title)
                <a href="{{ $routePage === 'dashboard' ? route('admin.index') : route('admin.'.$routePage) }}" @class(['active' => $page === $routePage]) @if($page === $routePage) aria-current="page" @endif>{{ $title }}</a>
            @endforeach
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
                @php
                    $contentEntries = [
                        'education' => old('education', $profile->education->sortByDesc('sort_order')->map(fn ($item) => ['level' => $item->level, 'institution' => $item->institution, 'period' => $item->period])->values()->all()),
                        'skills' => old('skills', $profile->skills->sortByDesc('sort_order')->map(fn ($item) => ['name' => $item->name])->values()->all()),
                        'experiences' => old('experiences', $profile->experiences->groupBy('organization')->reverse()->map(fn ($items) => [
                            'organization' => $items->first()->organization,
                            'is_visible' => $items->first()->organizationRecord?->is_visible ?? true,
                            'roles' => $items->sortByDesc('sort_order')->map(fn ($item) => ['title' => $item->title, 'period' => $item->period])->values()->all(),
                        ])->values()->all()),
                        'achievements' => old('achievements', $profile->achievements->sortByDesc('sort_order')->map(fn ($item) => ['title' => $item->title, 'issuer' => $item->issuer, 'period' => $item->period])->values()->all()),
                    ];
                    foreach ($contentEntries as $entryType => $entries) {
                        $entries = is_array($entries) ? array_filter($entries, 'is_array') : [];
                        if ($entryType === 'experiences') {
                            foreach ($entries as $index => $entry) {
                                $roles = $entry['roles'] ?? [];
                                $roles = is_array($roles) ? array_values(array_filter($roles, 'is_array')) : [];
                                $entries[$index] = [
                                    'organization' => is_string($entry['organization'] ?? null) ? $entry['organization'] : '',
                                    'is_visible' => $entry['is_visible'] ?? true,
                                    'roles' => $roles === [] ? [[]] : $roles,
                                ];
                            }
                            $contentEntries[$entryType] = $entries === []
                                ? [['organization' => '', 'roles' => [[]]]]
                                : array_values($entries);
                            continue;
                        }
                        $contentEntries[$entryType] = $entries === [] ? [[]] : $entries;
                    }
                    $activeContentTab = old('active_tab', session('active_tab', 'education'));
                    if (!is_string($activeContentTab) || !array_key_exists($activeContentTab, $contentEntries)) {
                        $activeContentTab = 'education';
                    }
                @endphp
                <section class="admin-section">
                    <div class="admin-section-heading"><div><p class="eyebrow">Konten</p><h1>Pendidikan & konten</h1><p>Isi tiap kolom secara terpisah. Tambahkan atau hapus item sesuai kebutuhan.</p></div></div>
                    <nav class="admin-content-tabs" role="tablist" aria-label="Kategori pendidikan dan konten">
                        @foreach(['education' => 'Pendidikan', 'skills' => 'Keahlian', 'experiences' => 'Pengalaman Organisasi', 'achievements' => 'Prestasi'] as $tab => $label)
                            <button class="admin-content-tab @if($activeContentTab === $tab) is-active @endif" type="button" role="tab" id="content-tab-{{ $tab }}" aria-controls="content-panel-{{ $tab }}" aria-selected="{{ $activeContentTab === $tab ? 'true' : 'false' }}" tabindex="{{ $activeContentTab === $tab ? '0' : '-1' }}" data-content-tab="{{ $tab }}">{{ $label }}</button>
                        @endforeach
                    </nav>
                    <form class="admin-content-form" method="POST" action="{{ route('admin.content.update') }}">
                        @csrf @method('PUT')
                        <input type="hidden" name="active_tab" value="{{ $activeContentTab }}" data-active-content-tab>
                        <section class="admin-content-group" id="content-panel-education" role="tabpanel" aria-labelledby="content-tab-education" tabindex="0" data-content-panel="education" @if($activeContentTab !== 'education') hidden @endif>
                            <header class="admin-content-heading"><div><h2 id="education-heading">Pendidikan</h2><p>Masukkan jenjang, nama sekolah atau kampus, dan periode. Gunakan ikon titik untuk menggeser urutan.</p></div><button class="button button-quiet" type="button" data-add-entry="education">+ Tambah pendidikan</button></header>
                            <div class="admin-entry-list" data-entry-list="education">
                                @foreach($contentEntries['education'] as $index => $item)
                                    <fieldset class="admin-entry-card admin-sortable-entry" data-sortable-entry>
                                        <div class="admin-entry-card-heading"><button class="button button-quiet admin-drag-handle" type="button" data-drag-handle title="Geser untuk mengurutkan" aria-label="Ubah urutan pendidikan" aria-keyshortcuts="ArrowUp ArrowDown"><svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><circle cx="8" cy="5" r="1" fill="currentColor"/><circle cx="16" cy="5" r="1" fill="currentColor"/><circle cx="8" cy="12" r="1" fill="currentColor"/><circle cx="16" cy="12" r="1" fill="currentColor"/><circle cx="8" cy="19" r="1" fill="currentColor"/><circle cx="16" cy="19" r="1" fill="currentColor"/></svg></button><strong data-entry-title>Pendidikan {{ $loop->iteration }}</strong><button class="button button-danger" type="button" data-remove-entry>Hapus</button></div>
                                        <div class="admin-entry-fields admin-form-grid">
                                            <label>Jenjang<input name="education[{{ $index }}][level]" value="{{ data_get($item, 'level') }}" maxlength="255" placeholder="S1"></label>
                                            <label>Nama sekolah / kampus<input name="education[{{ $index }}][institution]" value="{{ data_get($item, 'institution') }}" maxlength="255" placeholder="Universitas ..."></label>
                                            <label>Periode<input name="education[{{ $index }}][period]" value="{{ data_get($item, 'period') }}" maxlength="255" placeholder="2024 - sekarang"></label>
                                        </div>
                                    </fieldset>
                                @endforeach
                            </div>
                            <template data-entry-template="education">
                                <fieldset class="admin-entry-card admin-sortable-entry" data-sortable-entry>
                                    <div class="admin-entry-card-heading"><button class="button button-quiet admin-drag-handle" type="button" data-drag-handle title="Geser untuk mengurutkan" aria-label="Ubah urutan pendidikan" aria-keyshortcuts="ArrowUp ArrowDown"><svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><circle cx="8" cy="5" r="1" fill="currentColor"/><circle cx="16" cy="5" r="1" fill="currentColor"/><circle cx="8" cy="12" r="1" fill="currentColor"/><circle cx="16" cy="12" r="1" fill="currentColor"/><circle cx="8" cy="19" r="1" fill="currentColor"/><circle cx="16" cy="19" r="1" fill="currentColor"/></svg></button><strong data-entry-title>Pendidikan baru</strong><button class="button button-danger" type="button" data-remove-entry>Hapus</button></div>
                                    <div class="admin-entry-fields admin-form-grid">
                                        <label>Jenjang<input name="education[__INDEX__][level]" maxlength="255" placeholder="S1"></label>
                                        <label>Nama sekolah / kampus<input name="education[__INDEX__][institution]" maxlength="255" placeholder="Universitas ..."></label>
                                        <label>Periode<input name="education[__INDEX__][period]" maxlength="255" placeholder="2024 - sekarang"></label>
                                    </div>
                                </fieldset>
                            </template>
                            <div class="admin-form-footer admin-content-save"><button class="button button-primary" type="submit">Simpan pendidikan</button></div>
                        </section>
                        <section class="admin-content-group" id="content-panel-skills" role="tabpanel" aria-labelledby="content-tab-skills" tabindex="0" data-content-panel="skills" @if($activeContentTab !== 'skills') hidden @endif>
                            <header class="admin-content-heading"><div><h2 id="skills-heading">Keahlian</h2><p>Tambahkan keahlian satu per satu, lalu geser ikon titik untuk mengatur urutan.</p></div><button class="button button-quiet" type="button" data-add-entry="skills">+ Tambah keahlian</button></header>
                            <div class="admin-entry-list" data-entry-list="skills">
                                @foreach($contentEntries['skills'] as $index => $item)
                                    <fieldset class="admin-entry-card admin-sortable-entry" data-sortable-entry>
                                        <div class="admin-entry-card-heading"><button class="button button-quiet admin-drag-handle" type="button" data-drag-handle title="Geser untuk mengurutkan" aria-label="Ubah urutan keahlian" aria-keyshortcuts="ArrowUp ArrowDown"><svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><circle cx="8" cy="5" r="1" fill="currentColor"/><circle cx="16" cy="5" r="1" fill="currentColor"/><circle cx="8" cy="12" r="1" fill="currentColor"/><circle cx="16" cy="12" r="1" fill="currentColor"/><circle cx="8" cy="19" r="1" fill="currentColor"/><circle cx="16" cy="19" r="1" fill="currentColor"/></svg></button><strong data-entry-title>Keahlian {{ $loop->iteration }}</strong><button class="button button-danger" type="button" data-remove-entry>Hapus</button></div>
                                        <div class="admin-entry-fields admin-form-grid admin-entry-fields-single">
                                            <label>Nama keahlian<input name="skills[{{ $index }}][name]" value="{{ data_get($item, 'name') }}" maxlength="255" placeholder="Contoh: Laravel"></label>
                                        </div>
                                    </fieldset>
                                @endforeach
                            </div>
                            <template data-entry-template="skills">
                                <fieldset class="admin-entry-card admin-sortable-entry" data-sortable-entry>
                                    <div class="admin-entry-card-heading"><button class="button button-quiet admin-drag-handle" type="button" data-drag-handle title="Geser untuk mengurutkan" aria-label="Ubah urutan keahlian" aria-keyshortcuts="ArrowUp ArrowDown"><svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><circle cx="8" cy="5" r="1" fill="currentColor"/><circle cx="16" cy="5" r="1" fill="currentColor"/><circle cx="8" cy="12" r="1" fill="currentColor"/><circle cx="16" cy="12" r="1" fill="currentColor"/><circle cx="8" cy="19" r="1" fill="currentColor"/><circle cx="16" cy="19" r="1" fill="currentColor"/></svg></button><strong data-entry-title>Keahlian baru</strong><button class="button button-danger" type="button" data-remove-entry>Hapus</button></div>
                                    <div class="admin-entry-fields admin-form-grid admin-entry-fields-single">
                                        <label>Nama keahlian<input name="skills[__INDEX__][name]" maxlength="255" placeholder="Contoh: Laravel"></label>
                                    </div>
                                </fieldset>
                            </template>
                            <div class="admin-form-footer admin-content-save"><button class="button button-primary" type="submit">Simpan keahlian</button></div>
                        </section>
                        <section class="admin-content-group" id="content-panel-experiences" role="tabpanel" aria-labelledby="content-tab-experiences" tabindex="0" data-content-panel="experiences" @if($activeContentTab !== 'experiences') hidden @endif>
                            <header class="admin-content-heading"><div><h2 id="experiences-heading">Pengalaman Organisasi</h2><p>Tambahkan organisasi dan peran atau kegiatan, lalu pilih apakah organisasi ditampilkan di beranda.</p></div><button class="button button-quiet" type="button" data-add-entry="experiences">+ Tambah organisasi</button></header>
                            <div class="admin-entry-list" data-entry-list="experiences">
                                @foreach($contentEntries['experiences'] as $index => $organization)
                                    <fieldset class="admin-entry-card admin-organization-card admin-sortable-entry" data-sortable-entry>
                                        <div class="admin-entry-card-heading"><button class="button button-quiet admin-drag-handle" type="button" data-drag-handle title="Geser untuk mengurutkan" aria-label="Ubah urutan organisasi" aria-keyshortcuts="ArrowUp ArrowDown"><svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><circle cx="8" cy="5" r="1" fill="currentColor"/><circle cx="16" cy="5" r="1" fill="currentColor"/><circle cx="8" cy="12" r="1" fill="currentColor"/><circle cx="16" cy="12" r="1" fill="currentColor"/><circle cx="8" cy="19" r="1" fill="currentColor"/><circle cx="16" cy="19" r="1" fill="currentColor"/></svg></button><strong data-entry-title>Organisasi {{ $loop->iteration }}</strong><button class="button button-danger" type="button" data-remove-entry>Hapus organisasi</button></div>
                                        <div class="admin-entry-fields admin-form-grid admin-entry-fields-single">
                                            <label>Nama organisasi<input name="experiences[{{ $index }}][organization]" value="{{ data_get($organization, 'organization') }}" maxlength="255" placeholder="Nama organisasi"></label>
                                        </div>
                                        <label class="checkbox-field admin-organization-visibility"><input type="hidden" name="experiences[{{ $index }}][is_visible]" value="0"><input type="checkbox" name="experiences[{{ $index }}][is_visible]" value="1" @checked(data_get($organization, 'is_visible', true))> Tampilkan di beranda</label>
                                        <div class="admin-roles">
                                            <div class="admin-roles-heading"><strong>Peran / Kegiatan</strong><button class="button button-quiet" type="button" data-add-role>+ Tambah peran / kegiatan</button></div>
                                            <div class="admin-role-list" data-role-list>
                                                @foreach(data_get($organization, 'roles', []) as $roleIndex => $role)
                                                    <fieldset class="admin-role-card admin-sortable-entry" data-role-entry data-sortable-entry>
                                                        <div class="admin-role-card-heading"><button class="button button-quiet admin-drag-handle" type="button" data-drag-handle title="Geser untuk mengurutkan" aria-label="Ubah urutan peran atau kegiatan" aria-keyshortcuts="ArrowUp ArrowDown"><svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><circle cx="8" cy="5" r="1" fill="currentColor"/><circle cx="16" cy="5" r="1" fill="currentColor"/><circle cx="8" cy="12" r="1" fill="currentColor"/><circle cx="16" cy="12" r="1" fill="currentColor"/><circle cx="8" cy="19" r="1" fill="currentColor"/><circle cx="16" cy="19" r="1" fill="currentColor"/></svg></button><strong data-role-title>Peran / Kegiatan {{ $loop->iteration }}</strong><button class="button button-danger" type="button" data-remove-role>Hapus peran</button></div>
                                                        <div class="admin-entry-fields admin-form-grid">
                                                            <label>Peran / kegiatan<input name="experiences[{{ $index }}][roles][{{ $roleIndex }}][title]" value="{{ data_get($role, 'title') }}" maxlength="255" placeholder="Contoh: Anggota, Sekretaris"></label>
                                                            <label>Periode<input name="experiences[{{ $index }}][roles][{{ $roleIndex }}][period]" value="{{ data_get($role, 'period') }}" maxlength="255" placeholder="2024 - 2025"></label>
                                                        </div>
                                                    </fieldset>
                                                @endforeach
                                            </div>
                                            <template data-role-template>
                                                <fieldset class="admin-role-card admin-sortable-entry" data-role-entry data-sortable-entry>
                                                    <div class="admin-role-card-heading"><button class="button button-quiet admin-drag-handle" type="button" data-drag-handle title="Geser untuk mengurutkan" aria-label="Ubah urutan peran atau kegiatan" aria-keyshortcuts="ArrowUp ArrowDown"><svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><circle cx="8" cy="5" r="1" fill="currentColor"/><circle cx="16" cy="5" r="1" fill="currentColor"/><circle cx="8" cy="12" r="1" fill="currentColor"/><circle cx="16" cy="12" r="1" fill="currentColor"/><circle cx="8" cy="19" r="1" fill="currentColor"/><circle cx="16" cy="19" r="1" fill="currentColor"/></svg></button><strong data-role-title>Peran / Kegiatan baru</strong><button class="button button-danger" type="button" data-remove-role>Hapus peran</button></div>
                                                    <div class="admin-entry-fields admin-form-grid">
                                                        <label>Peran / kegiatan<input name="experiences[{{ $index }}][roles][__ROLE_INDEX__][title]" maxlength="255" placeholder="Contoh: Anggota, Sekretaris"></label>
                                                        <label>Periode<input name="experiences[{{ $index }}][roles][__ROLE_INDEX__][period]" maxlength="255" placeholder="2024 - 2025"></label>
                                                    </div>
                                                </fieldset>
                                            </template>
                                        </div>
                                    </fieldset>
                                @endforeach
                            </div>
                            <template data-entry-template="experiences">
                                <fieldset class="admin-entry-card admin-organization-card admin-sortable-entry" data-sortable-entry>
                                    <div class="admin-entry-card-heading"><button class="button button-quiet admin-drag-handle" type="button" data-drag-handle title="Geser untuk mengurutkan" aria-label="Ubah urutan organisasi" aria-keyshortcuts="ArrowUp ArrowDown"><svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><circle cx="8" cy="5" r="1" fill="currentColor"/><circle cx="16" cy="5" r="1" fill="currentColor"/><circle cx="8" cy="12" r="1" fill="currentColor"/><circle cx="16" cy="12" r="1" fill="currentColor"/><circle cx="8" cy="19" r="1" fill="currentColor"/><circle cx="16" cy="19" r="1" fill="currentColor"/></svg></button><strong data-entry-title>Organisasi baru</strong><button class="button button-danger" type="button" data-remove-entry>Hapus organisasi</button></div>
                                    <div class="admin-entry-fields admin-form-grid admin-entry-fields-single">
                                        <label>Nama organisasi<input name="experiences[__INDEX__][organization]" maxlength="255" placeholder="Nama organisasi"></label>
                                    </div>
                                    <label class="checkbox-field admin-organization-visibility"><input type="hidden" name="experiences[__INDEX__][is_visible]" value="0"><input type="checkbox" name="experiences[__INDEX__][is_visible]" value="1" checked> Tampilkan di beranda</label>
                                    <div class="admin-roles">
                                        <div class="admin-roles-heading"><strong>Peran / Kegiatan</strong><button class="button button-quiet" type="button" data-add-role>+ Tambah peran / kegiatan</button></div>
                                        <div class="admin-role-list" data-role-list>
                                            <fieldset class="admin-role-card admin-sortable-entry" data-role-entry data-sortable-entry>
                                                <div class="admin-role-card-heading"><button class="button button-quiet admin-drag-handle" type="button" data-drag-handle title="Geser untuk mengurutkan" aria-label="Ubah urutan peran atau kegiatan" aria-keyshortcuts="ArrowUp ArrowDown"><svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><circle cx="8" cy="5" r="1" fill="currentColor"/><circle cx="16" cy="5" r="1" fill="currentColor"/><circle cx="8" cy="12" r="1" fill="currentColor"/><circle cx="16" cy="12" r="1" fill="currentColor"/><circle cx="8" cy="19" r="1" fill="currentColor"/><circle cx="16" cy="19" r="1" fill="currentColor"/></svg></button><strong data-role-title>Peran / Kegiatan 1</strong><button class="button button-danger" type="button" data-remove-role>Hapus peran</button></div>
                                                <div class="admin-entry-fields admin-form-grid">
                                                    <label>Peran / kegiatan<input name="experiences[__INDEX__][roles][0][title]" maxlength="255" placeholder="Contoh: Anggota, Sekretaris"></label>
                                                    <label>Periode<input name="experiences[__INDEX__][roles][0][period]" maxlength="255" placeholder="2024 - 2025"></label>
                                                </div>
                                            </fieldset>
                                        </div>
                                        <template data-role-template>
                                            <fieldset class="admin-role-card admin-sortable-entry" data-role-entry data-sortable-entry>
                                                <div class="admin-role-card-heading"><button class="button button-quiet admin-drag-handle" type="button" data-drag-handle title="Geser untuk mengurutkan" aria-label="Ubah urutan peran atau kegiatan" aria-keyshortcuts="ArrowUp ArrowDown"><svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><circle cx="8" cy="5" r="1" fill="currentColor"/><circle cx="16" cy="5" r="1" fill="currentColor"/><circle cx="8" cy="12" r="1" fill="currentColor"/><circle cx="16" cy="12" r="1" fill="currentColor"/><circle cx="8" cy="19" r="1" fill="currentColor"/><circle cx="16" cy="19" r="1" fill="currentColor"/></svg></button><strong data-role-title>Peran / Kegiatan baru</strong><button class="button button-danger" type="button" data-remove-role>Hapus peran</button></div>
                                                <div class="admin-entry-fields admin-form-grid">
                                                    <label>Peran / kegiatan<input name="experiences[__INDEX__][roles][__ROLE_INDEX__][title]" maxlength="255" placeholder="Contoh: Anggota, Sekretaris"></label>
                                                    <label>Periode<input name="experiences[__INDEX__][roles][__ROLE_INDEX__][period]" maxlength="255" placeholder="2024 - 2025"></label>
                                                </div>
                                            </fieldset>
                                        </template>
                                    </div>
                                </fieldset>
                            </template>
                            <div class="admin-form-footer admin-content-save"><button class="button button-primary" type="submit">Simpan pengalaman</button></div>
                        </section>
                        <section class="admin-content-group" id="content-panel-achievements" role="tabpanel" aria-labelledby="content-tab-achievements" tabindex="0" data-content-panel="achievements" @if($activeContentTab !== 'achievements') hidden @endif>
                            <header class="admin-content-heading"><div><h2 id="achievements-heading">Prestasi</h2><p>Tambahkan nama prestasi beserta penyelenggara dan tahunnya, lalu geser ikon titik untuk mengatur urutan.</p></div><button class="button button-quiet" type="button" data-add-entry="achievements">+ Tambah prestasi</button></header>
                            <div class="admin-entry-list" data-entry-list="achievements">
                                @foreach($contentEntries['achievements'] as $index => $item)
                                    <fieldset class="admin-entry-card admin-sortable-entry" data-sortable-entry>
                                        <div class="admin-entry-card-heading"><button class="button button-quiet admin-drag-handle" type="button" data-drag-handle title="Geser untuk mengurutkan" aria-label="Ubah urutan prestasi" aria-keyshortcuts="ArrowUp ArrowDown"><svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><circle cx="8" cy="5" r="1" fill="currentColor"/><circle cx="16" cy="5" r="1" fill="currentColor"/><circle cx="8" cy="12" r="1" fill="currentColor"/><circle cx="16" cy="12" r="1" fill="currentColor"/><circle cx="8" cy="19" r="1" fill="currentColor"/><circle cx="16" cy="19" r="1" fill="currentColor"/></svg></button><strong data-entry-title>Prestasi {{ $loop->iteration }}</strong><button class="button button-danger" type="button" data-remove-entry>Hapus</button></div>
                                        <div class="admin-entry-fields admin-form-grid">
                                            <label>Nama prestasi<input name="achievements[{{ $index }}][title]" value="{{ data_get($item, 'title') }}" maxlength="255" placeholder="Nama penghargaan atau prestasi"></label>
                                            <label>Penyelenggara<input name="achievements[{{ $index }}][issuer]" value="{{ data_get($item, 'issuer') }}" maxlength="255" placeholder="Nama penyelenggara"></label>
                                            <label>Tahun / periode<input name="achievements[{{ $index }}][period]" value="{{ data_get($item, 'period') }}" maxlength="255" placeholder="2025"></label>
                                        </div>
                                    </fieldset>
                                @endforeach
                            </div>
                            <template data-entry-template="achievements">
                                <fieldset class="admin-entry-card admin-sortable-entry" data-sortable-entry>
                                    <div class="admin-entry-card-heading"><button class="button button-quiet admin-drag-handle" type="button" data-drag-handle title="Geser untuk mengurutkan" aria-label="Ubah urutan prestasi" aria-keyshortcuts="ArrowUp ArrowDown"><svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><circle cx="8" cy="5" r="1" fill="currentColor"/><circle cx="16" cy="5" r="1" fill="currentColor"/><circle cx="8" cy="12" r="1" fill="currentColor"/><circle cx="16" cy="12" r="1" fill="currentColor"/><circle cx="8" cy="19" r="1" fill="currentColor"/><circle cx="16" cy="19" r="1" fill="currentColor"/></svg></button><strong data-entry-title>Prestasi baru</strong><button class="button button-danger" type="button" data-remove-entry>Hapus</button></div>
                                    <div class="admin-entry-fields admin-form-grid">
                                        <label>Nama prestasi<input name="achievements[__INDEX__][title]" maxlength="255" placeholder="Nama penghargaan atau prestasi"></label>
                                        <label>Penyelenggara<input name="achievements[__INDEX__][issuer]" maxlength="255" placeholder="Nama penyelenggara"></label>
                                        <label>Tahun / periode<input name="achievements[__INDEX__][period]" maxlength="255" placeholder="2025"></label>
                                    </div>
                                </fieldset>
                            </template>
                            <div class="admin-form-footer admin-content-save"><button class="button button-primary" type="submit">Simpan prestasi</button></div>
                        </section>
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
                    <div class="admin-section-heading admin-projects-heading">
                        <div><p class="eyebrow">Portofolio</p><h1>Proyek</h1><p>Proyek yang disimpan akan langsung tersedia pada bagian portofolio beranda.</p></div>
                        <button class="button button-primary" type="button" data-add-project>+ Tambah Proyek</button>
                    </div>
                    <dialog class="admin-project-dialog" id="adminProjectDialog" aria-labelledby="adminProjectDialogTitle" data-open-on-load="{{ $editingProject || $errors->any() ? 'true' : 'false' }}">
                        <div class="admin-project-dialog-heading">
                            <div><p class="eyebrow">Kelola portofolio</p><h2 id="adminProjectDialogTitle">{{ $editingProject || old('project_id') ? 'Ubah Proyek' : 'Tambah Proyek' }}</h2></div>
                            <button class="button button-quiet" type="button" data-close-project aria-label="Tutup formulir proyek">Tutup</button>
                        </div>
                        <form class="admin-card admin-form-grid admin-project-form" id="adminProjectForm" method="POST" action="{{ route('admin.projects.save') }}" enctype="multipart/form-data" data-create-sort-order="{{ $projects->count() }}">
                            @csrf
                            <input type="hidden" name="project_id" id="projectId" value="{{ old('project_id', $editingProject?->id) }}">
                            <label>Nama proyek<input name="title" id="projectTitle" value="{{ old('title', $editingProject?->title) }}" required maxlength="255"></label>
                            <label>Urutan tampil<input type="number" name="sort_order" id="projectSortOrder" min="0" max="65535" value="{{ old('sort_order', $editingProject?->sort_order ?? $projects->count()) }}" required></label>
                            <label class="full-field">Deskripsi<textarea name="description" id="projectDescription" rows="3" maxlength="10000">{{ old('description', $editingProject?->description) }}</textarea></label>
                            <label>Link demo<input type="url" name="demo_url" id="projectDemoUrl" value="{{ old('demo_url', $editingProject?->demo_url) }}" placeholder="https://"></label>
                            <label>Link GitHub<input type="url" name="github_url" id="projectGithubUrl" value="{{ old('github_url', $editingProject?->github_url) }}" placeholder="https://"></label>
                            <label class="full-field">Teknologi<input name="tech_stack" id="projectTechStack" value="{{ old('tech_stack', $editingProject?->techStacks->pluck('name')->implode(', ')) }}" placeholder="Laravel, PHP, MySQL"><small>Pisahkan dengan koma.</small></label>
                            <div class="admin-project-image-preview" id="projectImagePreview" @if(!$editingProject?->image) hidden @endif><img id="projectCurrentImage" src="{{ $editingProject?->image ? asset($editingProject->image) : '' }}" alt=""><span>Gambar saat ini</span></div>
                            <label>Gambar proyek<input type="file" name="image" id="projectImage" accept="image/jpeg,image/png,image/webp"><small>JPG, PNG, atau WebP, maks. 5 MB. Kosongkan jika gambar saat ini ingin dipertahankan.</small></label>
                            <label class="checkbox-field"><input type="checkbox" name="is_featured" id="projectFeatured" value="1" @checked(old('is_featured', $editingProject?->is_featured ?? false))> Tandai sebagai proyek unggulan</label>
                            <div class="admin-form-footer">
                                <button class="button button-primary" type="submit" id="projectSubmitButton">{{ $editingProject || old('project_id') ? 'Simpan perubahan' : 'Tambah proyek' }}</button>
                                <button class="button button-quiet" type="button" data-close-project>Batal</button>
                            </div>
                        </form>
                    </dialog>
                    <div class="admin-project-list">
                        @foreach($projects as $project)
                            <article class="admin-project-row">
                                @if($project->image)<img src="{{ asset($project->image) }}" alt="" loading="lazy">@else<div class="admin-project-placeholder">N</div>@endif
                                <div class="admin-project-info"><strong>{{ $project->title }}</strong><span>Urutan {{ $project->sort_order }}@if($project->is_featured) · Unggulan @endif</span><small>{{ $project->techStacks->pluck('name')->implode(' · ') }}</small></div>
                                <div class="admin-row-actions">
                                    <button
                                        class="button button-quiet"
                                        type="button"
                                        data-edit-project
                                        data-project-id="{{ $project->id }}"
                                        data-project-title="{{ $project->title }}"
                                        data-project-description="{{ $project->description }}"
                                        data-project-demo-url="{{ $project->demo_url }}"
                                        data-project-github-url="{{ $project->github_url }}"
                                        data-project-tech-stack="{{ $project->techStacks->pluck('name')->implode(', ') }}"
                                        data-project-sort-order="{{ $project->sort_order }}"
                                        data-project-featured="{{ $project->is_featured ? '1' : '0' }}"
                                        data-project-image="{{ $project->image ? asset($project->image) : '' }}"
                                        aria-label="Ubah proyek {{ $project->title }}"
                                    >Ubah</button>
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
