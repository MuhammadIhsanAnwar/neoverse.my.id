<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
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

    public function test_artisan_console_requires_authentication_and_runs_about(): void
    {
        $this->get('/artisan')->assertStatus(200);
        $this->postJson('/artisan/run', ['command' => 'about'])
            ->assertForbidden();

        $this->withSession(['artisan_console_authenticated' => true])
            ->postJson('/artisan/run', ['command' => 'about'])
            ->assertOk()
            ->assertJson(['success' => true]);
    }
}
