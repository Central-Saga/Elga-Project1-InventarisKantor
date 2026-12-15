<?php

namespace Tests\Feature;

use App\Models\Asset;
use App\Models\AssetLoan;
use App\Models\Atk;
use App\Models\AtkRequest;
use App\Models\Category;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class IdorAuthorizationTest extends TestCase
{
    use RefreshDatabase;

    public function test_employee_cannot_access_or_mutate_another_employees_loans_or_atk_requests(): void
    {
        $admin = User::forceCreate([
            'name' => 'Admin IDOR',
            'email' => 'admin.idor@example.com',
            'password' => bcrypt('password'),
            'role' => 'admin',
        ]);
        $employeeA = User::forceCreate([
            'name' => 'Employee A',
            'email' => 'empa@example.com',
            'password' => bcrypt('password'),
            'role' => 'employee',
        ]);
        $employeeB = User::forceCreate([
            'name' => 'Employee B',
            'email' => 'empb@example.com',
            'password' => bcrypt('password'),
            'role' => 'employee',
        ]);

        $category = Category::create(['name' => 'Elektronik', 'type' => 'asset']);
        $asset = Asset::create([
            'category_id' => $category->id,
            'asset_code' => 'AST-IDOR-001',
            'name' => 'Laptop A',
            'condition' => 'good',
            'status' => 'available',
            'stock' => 2,
        ]);
        $atk = Atk::create([
            'item_code' => 'ATK-IDOR-001',
            'name' => 'Pulpen Hitam',
            'stock' => 20,
            'unit' => 'Pcs',
        ]);

        $loanA = AssetLoan::create([
            'asset_id' => $asset->id,
            'user_id' => $employeeA->id,
            'borrower_name' => $employeeA->name,
            'loan_date' => now()->toDateString(),
            'expected_return_date' => now()->addDays(2)->toDateString(),
            'status' => 'borrowed',
        ]);
        $atkRequestA = AtkRequest::create([
            'user_id' => $employeeA->id,
            'borrower_name' => $employeeA->name,
            'atk_id' => $atk->id,
            'quantity' => 2,
            'status' => 'pending',
        ]);

        // Employee B cannot see Employee A's loans or ATK requests in index listings
        Sanctum::actingAs($employeeB);
        $this->getJson('/api/v1/loans')
            ->assertOk()
            ->assertJsonCount(0, 'data');

        $this->getJson('/api/v1/atk-requests')
            ->assertOk()
            ->assertJsonCount(0, 'data');

        // Employee B cannot mutate Employee A's loan or ATK request by guessing ID
        $this->postJson("/api/v1/loans/{$loanA->id}/return-request")
            ->assertForbidden();

        $this->patchJson("/api/v1/loans/{$loanA->id}/status", ['status' => 'approved'])
            ->assertForbidden();

        $this->postJson("/api/v1/loans/{$loanA->id}/return", ['return_condition' => 'good'])
            ->assertForbidden();

        $this->patchJson("/api/v1/atk-requests/{$atkRequestA->id}/status", ['status' => 'approved'])
            ->assertForbidden();

        // Admin can see Employee A's loan and ATK request
        Sanctum::actingAs($admin);
        $this->getJson('/api/v1/loans')
            ->assertOk()
            ->assertJsonCount(1, 'data');

        $this->getJson('/api/v1/atk-requests')
            ->assertOk()
            ->assertJsonCount(1, 'data');
    }
}
