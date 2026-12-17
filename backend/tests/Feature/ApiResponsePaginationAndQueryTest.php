<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class ApiResponsePaginationAndQueryTest extends TestCase
{
    use RefreshDatabase;

    public function test_users_endpoint_is_paginated_and_endpoints_avoid_lazy_loading(): void
    {
        $admin = User::forceCreate([
            'name' => 'Admin Paginate',
            'email' => 'admin.paginate@example.com',
            'password' => bcrypt('password'),
            'role' => 'admin',
        ]);
        Sanctum::actingAs($admin);

        Model::preventLazyLoading(true);
        try {
            $this->getJson('/api/v1/users?per_page=10')
                ->assertOk()
                ->assertJsonPath('success', true)
                ->assertJsonStructure([
                    'success',
                    'data',
                    'meta' => ['current_page', 'last_page', 'per_page', 'total'],
                ]);

            $this->getJson('/api/v1/assets')->assertOk();
            $this->getJson('/api/v1/loans')->assertOk();
            $this->getJson('/api/v1/atk-requests')->assertOk();
        } finally {
            Model::preventLazyLoading(false);
        }
    }
}
