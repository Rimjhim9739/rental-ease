<?php

namespace Tests\Feature;

use Database\Seeders\BikeSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RentalEasePagesTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();

        $this->seed(BikeSeeder::class);
    }

    public function test_core_pages_load_successfully(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('Take the scenic');

        $this->get('/bikes')
            ->assertOk()
            ->assertSee('Our bikes')
            ->assertSee('Honda Activa 6G');

        $this->get('/account')
            ->assertOk()
            ->assertSee('login-panel')
            ->assertSee('register-panel');
    }

    public function test_browse_page_shows_at_least_four_sample_bikes(): void
    {
        $response = $this->get('/bikes')->assertOk();

        $response->assertSee('Royal Enfield Classic 350')
            ->assertSee('KTM Duke 390')
            ->assertSee('Honda CB350 Hness')
            ->assertSee('Honda Activa 6G');
    }
}
