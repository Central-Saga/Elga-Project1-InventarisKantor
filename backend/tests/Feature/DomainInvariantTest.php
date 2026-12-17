<?php

namespace Tests\Feature;

use App\DTOs\AssetData;
use App\DTOs\AtkData;
use App\DTOs\AtkRequestData;
use App\DTOs\AtkTransactionData;
use App\Models\Atk;
use App\Models\Category;
use App\Models\User;
use App\Services\AssetService;
use App\Services\AtkRequestService;
use App\Services\AtkService;
use App\Services\AtkStockService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Validation\ValidationException;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class DomainInvariantTest extends TestCase
{
    use RefreshDatabase;

    public function test_api_rejects_negative_stock_and_quantities_with_422(): void
    {
        $admin = User::forceCreate([
            'name' => 'Admin Invariant',
            'email' => 'admin.invariant@example.com',
            'password' => bcrypt('password'),
            'role' => 'admin',
        ]);
        $category = Category::create(['name' => 'Elektronik', 'type' => 'asset']);
        $atk = Atk::create([
            'item_code' => 'ATK-INV-001',
            'name' => 'Tinta Printer',
            'stock' => 10,
            'unit' => 'Botol',
            'min_stock' => 2,
        ]);
        Sanctum::actingAs($admin);

        $this->postJson('/api/v1/assets', [
            'name' => 'Laptop',
            'category_id' => $category->id,
            'condition' => 'good',
            'stock' => -1,
        ])->assertStatus(422);

        $this->postJson('/api/v1/atks', [
            'name' => 'Kertas',
            'stock' => -5,
            'unit' => 'Rim',
        ])->assertStatus(422);

        $this->postJson("/api/v1/atks/{$atk->id}/add-stock", [
            'additional_stock' => -3,
        ])->assertStatus(422);

        $this->postJson('/api/v1/atk-transactions', [
            'atk_id' => $atk->id,
            'type' => 'in',
            'qty' => -2,
            'recipient_or_supplier' => 'Supplier A',
        ])->assertStatus(422);

        $this->postJson('/api/v1/atk-requests', [
            'atk_id' => $atk->id,
            'quantity' => -1,
        ])->assertStatus(422);
    }

    public function test_domain_services_reject_negative_stock_and_quantities(): void
    {
        $user = User::forceCreate([
            'name' => 'User Invariant',
            'email' => 'user.invariant@example.com',
            'password' => bcrypt('password'),
            'role' => 'employee',
        ]);
        $category = Category::create(['name' => 'Furniture', 'type' => 'asset']);
        $atk = Atk::create([
            'item_code' => 'ATK-INV-002',
            'name' => 'Map Folder',
            'stock' => 5,
            'unit' => 'Pcs',
            'min_stock' => 1,
        ]);

        try {
            app(AssetService::class)->create(AssetData::fromArray([
                'name' => 'Meja',
                'category_id' => $category->id,
                'condition' => 'good',
                'stock' => -1,
            ]));
            $this->fail('Expected ValidationException for negative asset stock');
        } catch (ValidationException $e) {
            $this->assertArrayHasKey('stock', $e->errors());
        }

        try {
            app(AtkService::class)->create(AtkData::fromArray([
                'name' => 'Penghapus',
                'stock' => -1,
                'unit' => 'Pcs',
            ]));
            $this->fail('Expected ValidationException for negative atk stock');
        } catch (ValidationException $e) {
            $this->assertArrayHasKey('stock', $e->errors());
        }

        try {
            app(AtkStockService::class)->addStock($atk->id, -2);
            $this->fail('Expected ValidationException for negative addStock amount');
        } catch (ValidationException $e) {
            $this->assertArrayHasKey('additional_stock', $e->errors());
        }

        try {
            app(AtkStockService::class)->recordTransaction(AtkTransactionData::fromArray([
                'atk_id' => $atk->id,
                'type' => 'in',
                'qty' => 0,
                'recipient_or_supplier' => 'Vendor',
            ]));
            $this->fail('Expected ValidationException for non-positive transaction qty');
        } catch (ValidationException $e) {
            $this->assertArrayHasKey('qty', $e->errors());
        }

        try {
            app(AtkRequestService::class)->create(AtkRequestData::fromArray([
                'atk_id' => $atk->id,
                'quantity' => -1,
            ]), $user);
            $this->fail('Expected ValidationException for negative atk request quantity');
        } catch (ValidationException $e) {
            $this->assertArrayHasKey('quantity', $e->errors());
        }
    }
}
