<?php

namespace Tests\Feature;

use App\Models\Atk;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class AtkManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_update_and_delete_atk_stock(): void
    {
        $admin = User::forceCreate([
            'name' => 'Admin',
            'email' => 'admin@example.com',
            'password' => bcrypt('password'),
            'role' => 'admin',
        ]);
        $atk = Atk::create([
            'item_code' => 'ATK-TEST-001',
            'name' => 'Kertas A4',
            'stock' => 10,
            'unit' => 'Rim',
            'min_stock' => 5,
        ]);
        Sanctum::actingAs($admin);

        $this->putJson("/api/v1/atks/{$atk->id}", [
            'name' => 'Kertas A4 Premium',
            'stock' => 25,
            'unit' => 'Rim',
            'min_stock' => 8,
        ])->assertOk()->assertJsonPath('data.stock', 25);

        $this->deleteJson("/api/v1/atks/{$atk->id}")
            ->assertOk();
        $this->assertSoftDeleted('atks', ['id' => $atk->id]);
    }

    public function test_employee_cannot_update_or_delete_atk_stock(): void
    {
        $employee = User::forceCreate([
            'name' => 'Employee',
            'email' => 'employee@example.com',
            'password' => bcrypt('password'),
            'role' => 'employee',
        ]);
        $atk = Atk::create([
            'item_code' => 'ATK-TEST-002',
            'name' => 'Pulpen',
            'stock' => 10,
            'unit' => 'Pcs',
        ]);
        Sanctum::actingAs($employee);

        $this->putJson("/api/v1/atks/{$atk->id}", [
            'name' => 'Pulpen Biru',
            'stock' => 10,
            'unit' => 'Pcs',
        ])->assertForbidden();

        $this->deleteJson("/api/v1/atks/{$atk->id}")
            ->assertForbidden();
    }

    public function test_show_atk_returns_200_404_and_401_appropriately(): void
    {
        $atk = Atk::create([
            'item_code' => 'ATK-TEST-003',
            'name' => 'Spidol Papan Tulis',
            'stock' => 15,
            'unit' => 'Pcs',
            'min_stock' => 3,
        ]);

        // Unauthenticated -> 401
        $this->getJson("/api/v1/atks/{$atk->id}")
            ->assertUnauthorized();

        $employee = User::forceCreate([
            'name' => 'Employee Show',
            'email' => 'employee.show@example.com',
            'password' => bcrypt('password'),
            'role' => 'employee',
        ]);
        Sanctum::actingAs($employee);

        // Existing ATK -> 200 with envelope
        $this->getJson("/api/v1/atks/{$atk->id}")
            ->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.id', $atk->id)
            ->assertJsonPath('data.item_code', 'ATK-TEST-003')
            ->assertJsonPath('data.name', 'Spidol Papan Tulis');

        // Missing ATK -> 404
        $this->getJson('/api/v1/atks/999999')
            ->assertNotFound();
    }
}
