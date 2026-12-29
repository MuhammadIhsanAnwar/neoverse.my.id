<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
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

    public function test_cv_and_public_apis_are_available(): void
    {
        $this->get('/cv')->assertStatus(200);
        $this->getJson('/api/profile')->assertOk()->assertJsonStructure(['name', 'email']);
        $this->getJson('/api/projects')->assertOk()->assertJsonStructure(['success', 'data']);
    }

    public function test_legacy_dump_is_imported_into_normalized_tables(): void
    {
        $this->assertDatabaseHas('profiles', [
            'name' => 'Muhammad Ihsan Anwar 251402044',
            'email' => 'muhammadihsananwar3@gmail.com',
            'avatar' => 'storage/portfolio/foto1_1770641416.png',
        ]);
        $this->assertDatabaseCount('education', 2);
        $this->assertDatabaseCount('skills', 13);
        $this->assertDatabaseCount('experiences', 5);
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

    public function test_public_uploads_are_written_under_public_storage(): void
    {
        $relativePath = 'verification-'.Str::uuid().'.txt';
        $disk = Storage::disk('public');

        $this->assertSame(public_path('storage/uploads'), config('filesystems.disks.public.root'));

        try {
            $disk->put($relativePath, 'stored publicly');
            $this->assertFileExists(public_path('storage/uploads/'.$relativePath));
            $this->assertSame(asset('storage/uploads/'.$relativePath), $disk->url($relativePath));
        } finally {
            $disk->delete($relativePath);
        }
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
