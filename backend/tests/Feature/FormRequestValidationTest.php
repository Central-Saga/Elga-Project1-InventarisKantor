<?php

namespace Tests\Feature;

use App\Models\Atk;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class FormRequestValidationTest extends TestCase
{
    use RefreshDatabase;

    public function test_short_password_is_rejected_by_password_min_8_rule(): void
    {
        $admin = User::forceCreate([
            'name' => 'Admin Pass',
            'email' => 'admin.pass@example.com',
            'password' => bcrypt('password'),
            'role' => 'admin',
        ]);
        Sanctum::actingAs($admin);

        $this->postJson('/api/v1/users', [
            'name' => 'Short Pass',
            'email' => 'short@example.com',
            'password' => '123456',
            'role' => 'employee',
        ])->assertStatus(422)->assertJsonValidationErrors(['password']);
    }

    public function test_add_atk_stock_form_request_enforces_admin_and_positive_integer(): void
    {
        $employee = User::forceCreate([
            'name' => 'Employee Atk',
            'email' => 'emp.atk@example.com',
            'password' => bcrypt('password'),
            'role' => 'employee',
        ]);
        $admin = User::forceCreate([
            'name' => 'Admin Atk',
            'email' => 'admin.atk@example.com',
            'password' => bcrypt('password'),
            'role' => 'admin',
        ]);
        $atk = Atk::create([
            'item_code' => 'ATK-FR-001',
            'name' => 'Kertas A4',
            'stock' => 5,
            'unit' => 'Rim',
        ]);

        Sanctum::actingAs($employee);
        $this->postJson("/api/v1/atks/{$atk->id}/add-stock", ['additional_stock' => 5])
            ->assertForbidden();

        Sanctum::actingAs($admin);
        $this->postJson("/api/v1/atks/{$atk->id}/add-stock", ['additional_stock' => 0])
            ->assertStatus(422)->assertJsonValidationErrors(['additional_stock']);

        $this->postJson("/api/v1/atks/{$atk->id}/add-stock", ['additional_stock' => 5])
            ->assertOk()->assertJsonPath('data.stock', 10);
    }
}
