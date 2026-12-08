<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Artisan;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class RouteCacheTest extends TestCase
{
    use RefreshDatabase;

    public function test_routes_can_be_cached_without_closures(): void
    {
        try {
            $exitCode = Artisan::call('route:cache');
            $this->assertSame(0, $exitCode);
        } finally {
            Artisan::call('route:clear');
        }
    }

    public function test_authenticated_user_can_fetch_profile_via_controller_route(): void
    {
        $user = User::create([
            'name' => 'Test User',
            'email' => 'route.user@example.com',
            'password' => bcrypt('password'),
        ]);
        Sanctum::actingAs($user);

        $this->getJson('/api/v1/user')
            ->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.email', 'route.user@example.com');
    }
}
