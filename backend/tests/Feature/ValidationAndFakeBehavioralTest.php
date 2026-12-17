<?php

namespace Tests\Feature;

use App\Jobs\PruneExpiredTokensJob;
use App\Models\Category;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Queue;
use Illuminate\Support\Facades\Storage;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class ValidationAndFakeBehavioralTest extends TestCase
{
    use RefreshDatabase;

    public function test_all_critical_create_endpoints_return_422_with_validation_errors(): void
    {
        $admin = User::forceCreate([
            'name' => 'Admin Test',
            'email' => 'admin.val@example.com',
            'password' => bcrypt('password'),
            'role' => 'admin',
        ]);
        Sanctum::actingAs($admin);

        $this->postJson('/api/v1/assets', [])
            ->assertStatus(422)
            ->assertJsonValidationErrors(['name', 'category_id', 'condition']);

        $this->postJson('/api/v1/atks', [])
            ->assertStatus(422)
            ->assertJsonValidationErrors(['name', 'stock', 'unit']);

        $this->postJson('/api/v1/atk-requests', [])
            ->assertStatus(422)
            ->assertJsonValidationErrors(['atk_id', 'quantity']);

        $this->postJson('/api/v1/atk-transactions', [])
            ->assertStatus(422)
            ->assertJsonValidationErrors(['atk_id', 'type', 'qty', 'recipient_or_supplier']);

        $this->postJson('/api/v1/loans', [])
            ->assertStatus(422)
            ->assertJsonValidationErrors(['asset_id', 'loan_date', 'expected_return_date']);

        $this->postJson('/api/v1/users', [])
            ->assertStatus(422)
            ->assertJsonValidationErrors(['name', 'email', 'password', 'role']);
    }

    public function test_storage_and_queue_fakes_verify_asset_upload_and_job_dispatch(): void
    {
        Storage::fake('public');
        Queue::fake();

        $admin = User::forceCreate([
            'name' => 'Admin Fake',
            'email' => 'admin.fake@example.com',
            'password' => bcrypt('password'),
            'role' => 'admin',
        ]);
        $category = Category::create(['name' => 'IT', 'type' => 'asset']);
        Sanctum::actingAs($admin);

        $photo = UploadedFile::fake()->createWithContent(
            'device.png',
            base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mP8z8BQDwAEhQGAhKmMIQAAAABJRU5ErkJggg==')
        );

        $res = $this->post('/api/v1/assets', [
            'name' => 'Scanner',
            'category_id' => $category->id,
            'condition' => 'good',
            'photo' => $photo,
        ], ['Accept' => 'application/json'])->assertCreated();

        $this->assertNotEmpty($res->json('data.signed_photo_url'));
        $this->assertCount(1, Storage::disk('public')->allFiles('assets'));

        PruneExpiredTokensJob::dispatch();
        Queue::assertPushed(PruneExpiredTokensJob::class);
    }
}
