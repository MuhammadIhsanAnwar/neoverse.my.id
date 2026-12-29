<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    /**
     * A basic test example.
     */
    public function test_the_application_returns_a_successful_response(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
    }

    public function test_homepage_copyright_uses_the_current_year(): void
    {
        Carbon::setTestNow('2030-01-01 00:00:00');

        try {
            $this->get('/')
                ->assertOk()
                ->assertSee('&copy; 2030 Muhammad Ihsan Anwar 251402044 Copyright All Right Reserved.', false);
        } finally {
            Carbon::setTestNow();
        }
    }

    public function test_homepage_displays_six_games_and_database_contact_details(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertDontSee('PORTOFOLIO ·')
            ->assertDontSee('hero-stats', false)
            ->assertSee('Medan, Sumatera Utara, Indonesia')
            ->assertSee('data-icon="bird"', false)
            ->assertSee('Flappy Bird')
            ->assertSee('Click Speed')
            ->assertSee('Tap the Ball')
            ->assertSee('Memory Match')
            ->assertSee('Urutan Warna')
            ->assertSee('Reaction Time')
            ->assertSee('data-organization-carousel', false)
            ->assertSee('class="journey-organization"', false)
            ->assertSee('muhammadihsananwar3@gmail.com')
            ->assertSee('Medan, Sumatera Utara')
            ->assertSee('https://wa.me/6285279788815')
            ->assertSee('https://github.com/MuhammadIhsanAnwar')
            ->assertSee('js/portfolio-games.js')
            ->assertSee('homeLoader', false)
            ->assertSee('home-loader-logo', false)
            ->assertSee('connection-meter', false)
            ->assertSee('connectionSpeed', false)
            ->assertSee('<span>Kecepatan koneksi</span>', false)
            ->assertSee('connectionValue', false)
            ->assertSee('<span>Latensi</span>', false)
            ->assertDontSee('connectionNote', false)
            ->assertSee('connectionFill', false)
            ->assertSee('role="progressbar"', false)
            ->assertSee('aria-label="Perkiraan progres pemuatan"', false)
            ->assertSee('js/home-loader.js')
            ->assertSee('data-page-transition', false);
    }

    public function test_homepage_project_demo_and_source_links_are_prominent_actions(): void
    {
        DB::table('projects')->where('id', 1)->update([
            'demo_url' => 'https://example.com/demo',
            'github_url' => 'https://github.com/example/project',
        ]);

        $this->get('/')
            ->assertOk()
            ->assertSee('project-link-demo', false)
            ->assertSee('Demo')
            ->assertSee('project-link-source', false)
            ->assertSee('Source');
    }

    public function test_cv_and_public_apis_are_available(): void
    {
        $this->get('/cv')
            ->assertOk()
            ->assertSee('<nav class="nav site-nav">', false)
            ->assertSee('Beranda')
            ->assertSee('Tentang')
            ->assertSee('Pengalaman')
            ->assertSee('Proyek')
            ->assertSee('Mini Games')
            ->assertSee('Kontak')
            ->assertSee('CV')
            ->assertSee('Admin')
            ->assertSee('Unduh PNG')
            ->assertSee('Unduh JPG')
            ->assertSee('Unduh PDF')
            ->assertSee('js/cv-export.js')
            ->assertSee(route('home').'#about')
            ->assertSee(route('home').'#games')
            ->assertSee(route('home').'#contact');
        $this->getJson('/api/profile')
            ->assertOk()
            ->assertJsonStructure(['name', 'email'])
            ->assertJsonPath('experiences.0.organization', 'Badan Eksekutif Mahasiswa Universitas Sumatera Utara');
        $this->getJson('/api/projects')->assertOk()->assertJsonStructure(['success', 'data']);
    }

    public function test_brand_logo_is_used_across_public_admin_and_artisan_pages(): void
    {
        foreach (['/', '/cv', '/admin', '/artisan'] as $path) {
            $this->get($path)
                ->assertOk()
                ->assertSee('storage/logo/Neoverse%20No%20Bg.png')
                ->assertSee('family=Exo+2', false)
                ->assertSee('rel="icon" type="image/png"', false)
                ->assertSee('favicon.png');
        }

        $this->assertFileExists(public_path('storage/logo/Neoverse No Bg.png'));
        $this->assertFileExists(public_path('favicon.png'));
    }

    public function test_legacy_dump_is_imported_into_normalized_tables(): void
    {
        $this->assertDatabaseHas('profiles', [
            'name' => 'Muhammad Ihsan Anwar 251402044',
            'email' => 'muhammadihsananwar3@gmail.com',
            'avatar' => 'storage/profile-photos/foto1_1770641416.png',
        ]);
        $this->assertDatabaseCount('education', 2);
        $this->assertDatabaseCount('skills', 13);
        $this->assertDatabaseCount('experiences', 5);
        $this->assertDatabaseCount('organizations', 5);
        $this->assertFalse(Schema::hasColumn('experiences', 'profile_id'));
        $this->assertFalse(Schema::hasColumn('experiences', 'organization'));
        $organizationId = DB::table('organizations')
            ->where('name', 'Badan Eksekutif Mahasiswa Universitas Sumatera Utara')
            ->value('id');
        $this->assertDatabaseHas('experiences', [
            'organization_id' => $organizationId,
            'title' => 'Staff Kementerian Media dan Informasi',
        ]);
        $this->assertDatabaseCount('achievements', 5);
        $this->assertDatabaseCount('profile_photos', 3);
        $this->assertDatabaseCount('projects', 13);
        $this->assertDatabaseHas('project_tech_stacks', [
            'project_id' => 14,
            'name' => 'Laravel',
        ]);
        $this->assertDatabaseHas('contacts', [
            'github' => 'https://github.com/MuhammadIhsanAnwar',
            'city' => 'Sumatera Utara',
        ]);
    }

    public function test_public_uploads_are_written_to_dedicated_photo_directories(): void
    {
        $relativePath = 'project-photos/verification-'.Str::uuid().'.txt';
        $disk = Storage::disk('public');

        $this->assertSame(public_path('storage'), config('filesystems.disks.public.root'));

        try {
            $disk->put($relativePath, 'stored publicly');
            $this->assertFileExists(public_path('storage/'.$relativePath));
            $this->assertSame(asset('storage/'.$relativePath), $disk->url($relativePath));
        } finally {
            $disk->delete($relativePath);
        }
    }

    public function test_replacing_profile_and_project_images_deletes_old_files_and_uses_recognizable_names(): void
    {
        Storage::fake('public');
        $disk = Storage::disk('public');
        $this->withSession(['portfolio_admin_authenticated' => true]);

        $oldAvatarPath = 'profile-photos/profile-avatar-old.png';
        $disk->put($oldAvatarPath, 'old avatar');
        DB::table('profiles')->where('id', 1)->update([
            'avatar' => 'storage/'.$oldAvatarPath,
        ]);

        $this->put('/admin/profile', [
            'name' => 'Muhammad Ihsan Anwar',
            'job' => 'Developer',
            'email' => 'ihsan@example.com',
            'phone' => '',
            'location' => 'Medan',
            'bio' => 'Bio profil.',
            'about' => 'Tentang profil.',
            'avatar' => UploadedFile::fake()->image('avatar.png'),
        ])->assertRedirect();

        $newAvatarPath = DB::table('profiles')->where('id', 1)->value('avatar');
        $this->assertMatchesRegularExpression(
            '/^storage\/profile-photos\/profile-avatar-muhammad-ihsan-anwar-[0-9a-f-]{36}\.png$/',
            $newAvatarPath,
        );
        $disk->assertExists(Str::after($newAvatarPath, 'storage/'));
        $disk->assertMissing($oldAvatarPath);

        $projectId = DB::table('projects')->value('id');
        $oldProjectImagePath = 'project-photos/project-old-image.png';
        $disk->put($oldProjectImagePath, 'old project image');
        DB::table('projects')->where('id', $projectId)->update([
            'image' => 'storage/'.$oldProjectImagePath,
        ]);

        $this->post('/admin/projects', [
            'project_id' => $projectId,
            'title' => 'Portfolio Project',
            'description' => 'Deskripsi proyek.',
            'tech_stack' => 'Laravel',
            'sort_order' => 10,
            'image' => UploadedFile::fake()->image('project.png'),
        ])->assertRedirect();

        $newProjectImagePath = DB::table('projects')->where('id', $projectId)->value('image');
        $this->assertMatchesRegularExpression(
            '/^storage\/project-photos\/project-portfolio-project-[0-9a-f-]{36}\.png$/',
            $newProjectImagePath,
        );
        $disk->assertExists(Str::after($newProjectImagePath, 'storage/'));
        $disk->assertMissing($oldProjectImagePath);
    }

    public function test_existing_portfolio_media_paths_are_moved_to_public_storage_urls(): void
    {
        DB::table('profiles')->where('id', 1)->update(['avatar' => 'images/CV/old-profile.png']);
        DB::table('profile_photos')->where('id', 1)->update(['path' => 'images/CV/old-gallery.png']);
        DB::table('projects')->where('id', 1)->update(['image' => 'images/CV/old-project.png']);

        $migration = require base_path('database/migrations/2026_12_29_105732_move_portfolio_media_paths_to_public_storage.php');
        $migration->up();

        $this->assertDatabaseHas('profiles', ['id' => 1, 'avatar' => 'storage/portfolio/old-profile.png']);
        $this->assertDatabaseHas('profile_photos', ['id' => 1, 'path' => 'storage/portfolio/old-gallery.png']);
        $this->assertDatabaseHas('projects', ['id' => 1, 'image' => 'storage/portfolio/old-project.png']);

        $disk = Storage::disk('public');
        $disk->put('portfolio/old-profile.png', 'profile');
        $disk->put('uploads/profile-photos/old-avatar.png', 'avatar');
        $disk->put('portfolio/old-gallery.png', 'gallery');
        $disk->put('uploads/project-photos/old-project.png', 'project');
        DB::table('profiles')->where('id', 1)->update([
            'photo' => 'storage/uploads/profile-photos/old-avatar.png',
        ]);
        DB::table('projects')->where('id', 1)->update([
            'image' => 'storage/uploads/project-photos/old-project.png',
        ]);

        $mediaMigration = require base_path('database/migrations/2026_12_30_010300_move_portfolio_media_to_dedicated_folders.php');
        $mediaMigration->up();

        $this->assertDatabaseHas('profiles', ['id' => 1, 'avatar' => 'storage/profile-photos/old-profile.png']);
        $this->assertDatabaseHas('profiles', ['id' => 1, 'photo' => 'storage/profile-photos/old-avatar.png']);
        $this->assertDatabaseHas('profile_photos', ['id' => 1, 'path' => 'storage/profile-photos/old-gallery.png']);
        $this->assertDatabaseHas('projects', ['id' => 1, 'image' => 'storage/project-photos/old-project.png']);
        $disk->assertExists('profile-photos/old-profile.png');
        $disk->assertExists('profile-photos/old-avatar.png');
        $disk->assertExists('profile-photos/old-gallery.png');
        $disk->assertExists('project-photos/old-project.png');
        $disk->assertMissing('portfolio/old-profile.png');
        $disk->assertMissing('uploads/profile-photos/old-avatar.png');
        $disk->assertMissing('portfolio/old-gallery.png');
        $disk->assertMissing('uploads/project-photos/old-project.png');
        $this->assertDirectoryDoesNotExist(public_path('storage/portfolio'));
        $this->assertDirectoryDoesNotExist(public_path('storage/uploads'));
    }

    public function test_admin_pin_protects_the_content_management_panel(): void
    {
        config(['app.admin_panel_pin' => 'admin-test-pin']);

        $this->get('/admin')->assertOk()->assertSee('Masuk ke panel admin');
        $this->get('/admin/profile')->assertRedirect('/admin');
        $this->put('/admin/profile', [])->assertForbidden();
        $this->from('/admin')->post('/admin/login', ['pin' => 'wrong-pin'])->assertRedirect('/admin');
        $this->post('/admin/login', ['pin' => 'admin-test-pin'])
            ->assertRedirect('/admin')
            ->assertSessionHas('portfolio_admin_authenticated', true);
    }

    public function test_admin_navigation_opens_independent_pages(): void
    {
        $this->withSession(['portfolio_admin_authenticated' => true]);

        $this->get('/admin')->assertOk()
            ->assertSee('Ringkasan')
            ->assertDontSee('Setiap menu memiliki halamannya sendiri. Perubahan disimpan ke database.')
            ->assertDontSee('Lihat website')
            ->assertSee('href="'.route('admin.profile').'"', false)
            ->assertSee('<a class="brand" href="'.route('home').'" data-page-transition>', false);
        $this->get('/admin/profile')->assertOk()->assertSee('Simpan profil')->assertSee('name="name"', false);
        $this->get('/admin/content')->assertOk()
            ->assertSee('name="education[0][level]"', false)
            ->assertSee('name="skills[0][name]"', false)
            ->assertSee('name="experiences[0][organization]"', false)
            ->assertSee('name="experiences[0][is_visible]"', false)
            ->assertSee('name="experiences[0][roles][0][title]"', false)
            ->assertSee('name="experiences[0][roles][0][period]"', false)
            ->assertDontSee('name="experiences[0][roles][0][description]"', false)
            ->assertSee('name="achievements[0][title]"', false)
            ->assertSee('data-add-entry="education"', false)
            ->assertSee('+ Tambah organisasi')
            ->assertSee('Pengalaman Organisasi')
            ->assertSee('Tampilkan di beranda')
            ->assertSee('+ Tambah peran / kegiatan')
            ->assertSee('role="tablist"', false)
            ->assertSee('data-content-tab="experiences"', false)
            ->assertSee('data-content-panel="skills"', false)
            ->assertSee('data-content-panel="achievements"', false)
            ->assertSee('Simpan pendidikan')
            ->assertSee('Simpan keahlian')
            ->assertSee('Simpan pengalaman')
            ->assertSee('Simpan prestasi')
            ->assertSee('js/admin-content.js', false)
            ->assertDontSee('name="education_text"', false)
            ->assertDontSee('name="contact[email]"', false);
        $this->get('/admin/contact')->assertOk()
            ->assertSee('name="contact[email]"', false)
            ->assertDontSee('name="education[0][level]"', false);
        $this->get('/admin/projects')->assertOk()
            ->assertSee('Tambah proyek')
            ->assertSee('data-add-project', false)
            ->assertSee('data-edit-project', false)
            ->assertSee('js/admin-projects.js', false)
            ->assertSee('<dialog', false)
            ->assertSee('data-open-on-load="false"', false)
            ->assertSee('admin-project-list');
        $this->get('/admin/projects?project=1')->assertOk()
            ->assertSee('data-open-on-load="true"', false)
            ->assertSee('Ubah Proyek');
    }

    public function test_content_editor_requires_the_core_fields_for_a_partial_entry(): void
    {
        $this->from('/admin/content')
            ->withSession(['portfolio_admin_authenticated' => true])
            ->put('/admin/content', [
                'active_tab' => 'education',
                'education' => [
                    ['level' => 'S1', 'institution' => '', 'period' => '2025 - sekarang'],
                ],
            ])
            ->assertSessionHasErrors('education.0.institution');

        $this->assertDatabaseCount('education', 2);
        $this->get('/admin/content')->assertOk()
            ->assertSee('name="active_tab" value="education" data-active-content-tab', false);
    }

    public function test_content_editor_only_saves_the_selected_submenu(): void
    {
        $this->withSession(['portfolio_admin_authenticated' => true])
            ->put('/admin/content', [
                'active_tab' => 'skills',
                'skills' => [
                    ['name' => 'TypeScript'],
                ],
                'education' => [
                    ['level' => 'Invalid', 'institution' => '', 'period' => ''],
                ],
            ])
            ->assertRedirect()
            ->assertSessionHas('active_tab', 'skills')
            ->assertSessionHas('status', 'Keahlian berhasil disimpan.');

        $this->assertDatabaseCount('education', 2);
        $this->assertDatabaseCount('skills', 1);
        $this->assertDatabaseHas('skills', ['name' => 'TypeScript']);
        $this->assertDatabaseCount('experiences', 5);
        $this->assertDatabaseCount('achievements', 5);
        $this->get('/admin/content')->assertOk()
            ->assertSee('name="active_tab" value="skills" data-active-content-tab', false)
            ->assertSee('data-drag-handle', false)
            ->assertSee('ikon titik untuk mengatur urutan');
    }

    public function test_experience_organization_requires_at_least_one_role(): void
    {
        $this->from('/admin/content')
            ->withSession(['portfolio_admin_authenticated' => true])
            ->put('/admin/content', [
                'active_tab' => 'experiences',
                'experiences' => [
                    ['organization' => 'Organisasi baru', 'roles' => []],
                ],
            ])
            ->assertSessionHasErrors('experiences.0.roles');

        $this->assertDatabaseCount('experiences', 5);
    }

    public function test_admin_rejects_duplicate_experience_organizations(): void
    {
        $this->withSession(['portfolio_admin_authenticated' => true])
            ->from('/admin/content')
            ->put('/admin/content', [
                'active_tab' => 'experiences',
                'experiences' => [
                    ['organization' => 'Neoverse', 'roles' => [['title' => 'Developer']]],
                    ['organization' => 'neoverse', 'roles' => [['title' => 'Designer']]],
                ],
            ])
            ->assertSessionHasErrors('experiences.1.organization');

        $this->assertDatabaseCount('experiences', 5);
        $this->assertDatabaseCount('organizations', 5);
    }

    public function test_admin_can_toggle_organization_visibility_on_homepage(): void
    {
        $this->withSession(['portfolio_admin_authenticated' => true])
            ->put('/admin/content', [
                'active_tab' => 'experiences',
                'experiences' => [
                    [
                        'organization' => 'Organisasi tersembunyi',
                        'is_visible' => '0',
                        'roles' => [['title' => 'Peran tersembunyi', 'period' => '2026']],
                    ],
                    [
                        'organization' => 'Organisasi tampil',
                        'is_visible' => '1',
                        'roles' => [['title' => 'Peran tampil', 'period' => '2026']],
                    ],
                ],
            ])->assertRedirect();

        $this->assertDatabaseHas('organizations', [
            'name' => 'Organisasi tersembunyi',
            'is_visible' => false,
        ]);
        $this->assertDatabaseHas('organizations', [
            'name' => 'Organisasi tampil',
            'is_visible' => true,
        ]);

        $this->get('/')->assertOk()
            ->assertSee('Organisasi tampil')
            ->assertSee('Peran tampil')
            ->assertDontSee('Organisasi tersembunyi')
            ->assertDontSee('Peran tersembunyi');
    }

    public function test_admin_can_update_homepage_profile_content_and_project_uploads(): void
    {
        Storage::fake('public');
        $this->withSession(['portfolio_admin_authenticated' => true]);

        $this->put('/admin/profile', [
            'name' => 'Muhammad Ihsan Anwar Updated',
            'job' => 'Full-stack developer',
            'email' => 'ihsan@example.com',
            'phone' => '+62 812 0000',
            'location' => 'Medan',
            'bio' => 'Bio beranda yang diperbarui.',
            'about' => 'Tentang saya yang diperbarui.',
            'avatar' => UploadedFile::fake()->image('avatar.png'),
        ])->assertRedirect();

        $this->put('/admin/content', [
            'active_tab' => 'education',
            'education' => [
                ['level' => 'S1', 'institution' => 'Universitas Sumatera Utara', 'period' => '2025 - sekarang'],
                ['level' => 'SMA', 'institution' => 'MAN Asahan', 'period' => '2022 - 2025'],
            ],
        ])->assertRedirect();
        $this->put('/admin/content', [
            'active_tab' => 'skills',
            'skills' => [
                ['name' => 'Laravel'],
                ['name' => 'PHP'],
                ['name' => 'MySQL'],
            ],
        ])->assertRedirect();
        $this->put('/admin/content', [
            'active_tab' => 'experiences',
            'experiences' => [
                [
                    'organization' => 'Neoverse',
                    'roles' => [
                        ['title' => 'Developer', 'period' => '2026 - sekarang'],
                        ['title' => 'UI Designer', 'period' => '2025'],
                    ],
                ],
                [
                    'organization' => 'BEM USU',
                    'roles' => [
                        ['title' => 'Anggota', 'period' => '2024'],
                    ],
                ],
            ],
        ])->assertRedirect();
        $this->put('/admin/content', [
            'active_tab' => 'achievements',
            'achievements' => [
                ['title' => 'Juara', 'issuer' => 'Kampus', 'period' => '2026'],
                ['title' => 'Finalis', 'issuer' => 'Kompetisi', 'period' => '2025'],
            ],
        ])->assertRedirect();

        $this->put('/admin/contact', [
            'contact' => [
                'email' => 'ihsan@example.com',
                'website' => 'https://neoverse.my.id',
                'github' => 'https://github.com/MuhammadIhsanAnwar',
            ],
        ])->assertRedirect();

        $this->post('/admin/projects', [
            'title' => 'Proyek admin',
            'description' => 'Disimpan dari panel admin.',
            'demo_url' => 'https://example.com/demo',
            'github_url' => 'https://github.com/example/project',
            'tech_stack' => 'Laravel, PHP, MySQL',
            'sort_order' => 20,
            'is_featured' => '1',
            'image' => UploadedFile::fake()->image('project.png'),
        ])->assertRedirect();

        $this->assertDatabaseHas('profiles', ['name' => 'Muhammad Ihsan Anwar Updated']);
        $this->assertDatabaseCount('education', 2);
        $this->assertSame(
            ['Universitas Sumatera Utara', 'MAN Asahan'],
            DB::table('education')->orderByDesc('sort_order')->pluck('institution')->all(),
        );
        $this->assertDatabaseCount('skills', 3);
        $this->assertSame(
            ['Laravel', 'PHP', 'MySQL'],
            DB::table('skills')->orderByDesc('sort_order')->pluck('name')->all(),
        );
        $this->assertDatabaseCount('experiences', 3);
        $this->assertSame(
            ['Neoverse', 'BEM USU'],
            DB::table('organizations')->orderByDesc('sort_order')->pluck('name')->all(),
        );
        $organizationId = DB::table('organizations')->where('name', 'Neoverse')->value('id');
        $this->assertSame(
            ['Developer', 'UI Designer'],
            DB::table('experiences')->where('organization_id', $organizationId)->orderByDesc('sort_order')->pluck('title')->all(),
        );
        $this->assertDatabaseHas('experiences', [
            'organization_id' => $organizationId,
            'title' => 'Developer',
            'period' => '2026 - sekarang',
            'description' => null,
        ]);
        $this->assertDatabaseHas('experiences', ['organization_id' => $organizationId, 'title' => 'UI Designer']);
        $adminContentPage = $this->get('/admin/content')->assertOk()
            ->assertSee('value="Neoverse"', false)
            ->assertSee('value="Developer"', false)
            ->assertSee('name="experiences[0][roles][1][title]"', false)
            ->assertSee('value="Laravel"', false);
        $adminContentHtml = $adminContentPage->getContent();
        $this->assertLessThan(
            strpos($adminContentHtml, 'name="education[1][level]" value="SMA"'),
            strpos($adminContentHtml, 'name="education[0][level]" value="S1"'),
        );
        $this->assertLessThan(
            strpos($adminContentHtml, 'name="skills[1][name]" value="PHP"'),
            strpos($adminContentHtml, 'name="skills[0][name]" value="Laravel"'),
        );
        $this->assertLessThan(
            strpos($adminContentHtml, 'name="experiences[1][organization]" value="BEM USU"'),
            strpos($adminContentHtml, 'name="experiences[0][organization]" value="Neoverse"'),
        );
        $this->assertLessThan(
            strpos($adminContentHtml, 'name="experiences[0][roles][1][title]" value="UI Designer"'),
            strpos($adminContentHtml, 'name="experiences[0][roles][0][title]" value="Developer"'),
        );
        $this->assertLessThan(
            strpos($adminContentHtml, 'name="achievements[1][title]" value="Finalis"'),
            strpos($adminContentHtml, 'name="achievements[0][title]" value="Juara"'),
        );
        $this->assertSame(
            ['Juara', 'Finalis'],
            DB::table('achievements')->orderByDesc('sort_order')->pluck('title')->all(),
        );
        $cvPage = $this->get('/cv')->assertOk()
            ->assertSee('<section class="cv-organization">', false)
            ->assertSee('<h3>Neoverse</h3>', false)
            ->assertSee('<h3>BEM USU</h3>', false);
        $cvHtml = $cvPage->getContent();
        $this->assertLessThan(strpos($cvHtml, 'SMA - MAN Asahan'), strpos($cvHtml, 'S1 - Universitas Sumatera Utara'));
        $this->assertLessThan(strpos($cvHtml, '<span>PHP</span>'), strpos($cvHtml, '<span>Laravel</span>'));
        $this->assertLessThan(strpos($cvHtml, '<h3>BEM USU</h3>'), strpos($cvHtml, '<h3>Neoverse</h3>'));
        $this->assertLessThan(strpos($cvHtml, '<strong>UI Designer</strong>'), strpos($cvHtml, '<strong>Developer</strong>'));
        $this->assertLessThan(strpos($cvHtml, '<strong>Finalis</strong>'), strpos($cvHtml, '<strong>Juara</strong>'));
        $this->assertDatabaseHas('contacts', ['email' => 'ihsan@example.com']);
        $homepage = $this->get('/')->assertOk()
            ->assertSee('Developer')
            ->assertSee('UI Designer')
            ->assertSee('BEM USU');
        $homepageHtml = $homepage->getContent();
        $this->assertSame(1, substr_count($homepageHtml, '<h4 class="journey-organization-title">Neoverse</h4>'));
        $this->assertLessThan(
            strpos($homepageHtml, '<strong>MAN Asahan</strong>'),
            strpos($homepageHtml, '<strong>Universitas Sumatera Utara</strong>'),
        );
        $this->assertLessThan(strpos($homepageHtml, '<span>PHP</span>'), strpos($homepageHtml, '<span>Laravel</span>'));
        $this->assertLessThan(
            strpos($homepageHtml, '<h4 class="journey-organization-title">BEM USU</h4>'),
            strpos($homepageHtml, '<h4 class="journey-organization-title">Neoverse</h4>'),
        );
        $this->assertLessThan(strpos($homepageHtml, '<h5>UI Designer</h5>'), strpos($homepageHtml, '<h5>Developer</h5>'));
        $this->assertLessThan(strpos($homepageHtml, '<strong>Finalis</strong>'), strpos($homepageHtml, '<strong>Juara</strong>'));
        $profileAvatar = DB::table('profiles')->value('avatar');
        $this->assertStringStartsWith('storage/profile-photos/', $profileAvatar);
        Storage::disk('public')->assertExists(Str::after($profileAvatar, 'storage/'));
        $projectImage = DB::table('projects')->where('title', 'Proyek admin')->value('image');
        $this->assertStringStartsWith('storage/project-photos/', $projectImage);
        Storage::disk('public')->assertExists(Str::after($projectImage, 'storage/'));
        $this->assertDatabaseHas('project_tech_stacks', ['name' => 'Laravel']);

        $projectId = DB::table('projects')->where('title', 'Proyek admin')->value('id');
        $this->post('/admin/projects', [
            'project_id' => $projectId,
            'title' => 'Proyek admin diperbarui',
            'description' => 'Deskripsi diperbarui.',
            'tech_stack' => 'PHP, SQLite',
            'sort_order' => 21,
        ])->assertRedirect();

        $this->assertDatabaseHas('projects', ['id' => $projectId, 'title' => 'Proyek admin diperbarui']);
        $this->assertDatabaseHas('project_tech_stacks', ['project_id' => $projectId, 'name' => 'SQLite']);
        $this->delete('/admin/projects/'.$projectId)->assertRedirect();
        $this->assertDatabaseMissing('projects', ['id' => $projectId]);
        $this->assertDatabaseMissing('project_tech_stacks', ['project_id' => $projectId]);
        Storage::disk('public')->assertMissing(Str::after($projectImage, 'storage/'));
    }

    public function test_artisan_console_requires_authentication_and_returns_laravel_output(): void
    {
        $this->get('/artisan')->assertStatus(200);
        $this->postJson('/artisan/run', ['command' => 'about'])
            ->assertForbidden();

        $this->withSession(['artisan_console_authenticated' => true])
            ->postJson('/artisan/run', ['command' => 'migrate'])
            ->assertOk()
            ->assertJson(['success' => true])
            ->assertJsonStructure(['success', 'command', 'exit_code', 'output', 'error_output'])
            ->assertJsonPath('command', 'migrate')
            ->assertJsonPath('exit_code', 0)
            ->assertJsonPath('output', fn (string $output): bool => $output !== '');

        $this->withSession(['artisan_console_authenticated' => true])
            ->postJson('/artisan/run', ['command' => 'command-that-does-not-exist'])
            ->assertStatus(422)
            ->assertJsonPath('success', false)
            ->assertJsonPath('exit_code', 1)
            ->assertJsonPath('output', fn (string $output): bool => $output !== '');
    }
}
