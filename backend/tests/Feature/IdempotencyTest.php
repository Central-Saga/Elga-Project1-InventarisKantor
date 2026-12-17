<?php

namespace Tests\Feature;

use App\Models\Atk;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class IdempotencyTest extends TestCase
{
    use RefreshDatabase;

    public function test_duplicate_post_with_same_idempotency_key_does_not_duplicate_mutation(): void
    {
        $user = User::forceCreate([
            'name' => 'Idempotent User',
            'email' => 'idempotent@example.com',
            'password' => bcrypt('password'),
            'role' => 'employee',
        ]);
        $atk = Atk::create([
            'item_code' => 'ATK-IDEMP-001',
            'name' => 'Kertas HVS',
            'stock' => 10,
            'unit' => 'Rim',
        ]);
        Sanctum::actingAs($user);

        $first = $this->withHeaders(['Idempotency-Key' => 'req-key-123'])
            ->postJson('/api/v1/atk-requests', [
                'atk_id' => $atk->id,
                'quantity' => 3,
            ])
            ->assertCreated();

        $second = $this->withHeaders(['Idempotency-Key' => 'req-key-123'])
            ->postJson('/api/v1/atk-requests', [
                'atk_id' => $atk->id,
                'quantity' => 3,
            ])
            ->assertCreated()
            ->assertHeader('X-Idempotent-Replay', 'true');

        $this->assertSame($first->json('data.id'), $second->json('data.id'));
        $this->assertSame(7, $atk->fresh()->stock);
        $this->assertDatabaseCount('atk_requests', 1);
    }
}
