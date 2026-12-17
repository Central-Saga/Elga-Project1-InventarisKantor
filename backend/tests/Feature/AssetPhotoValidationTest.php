<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class AssetPhotoValidationTest extends TestCase
{
    use RefreshDatabase;

    public function test_asset_photo_must_be_jpg_jpeg_or_png_and_at_most_2mb(): void
    {
        Storage::fake('public');

        $admin = User::forceCreate([
            'name' => 'Admin Photo',
            'email' => 'admin.photo@example.com',
            'password' => bcrypt('password'),
            'role' => 'admin',
        ]);
        $category = Category::create(['name' => 'Elektronik', 'type' => 'asset']);
        Sanctum::actingAs($admin);

        // Oversized (>2048KB) -> 422
        $tooBig = UploadedFile::fake()->create('big.jpg', 2500, 'image/jpeg');
        $this->post('/api/v1/assets', [
            'name' => 'Kamera',
            'category_id' => $category->id,
            'condition' => 'good',
            'photo' => $tooBig,
        ], ['Accept' => 'application/json'])->assertStatus(422)->assertJsonValidationErrors(['photo']);

        // Disallowed MIME (pdf) -> 422
        $invalidMime = UploadedFile::fake()->create('doc.pdf', 100, 'application/pdf');
        $this->post('/api/v1/assets', [
            'name' => 'Proyektor',
            'category_id' => $category->id,
            'condition' => 'good',
            'photo' => $invalidMime,
        ], ['Accept' => 'application/json'])->assertStatus(422)->assertJsonValidationErrors(['photo']);

        // Valid PNG <= 2048KB -> 201
        $validPng = UploadedFile::fake()->createWithContent(
            'valid.png',
            base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mP8z8BQDwAEhQGAhKmMIQAAAABJRU5ErkJggg==')
        );
        $created = $this->post('/api/v1/assets', [
            'name' => 'Laptop Valid',
            'category_id' => $category->id,
            'condition' => 'good',
            'photo' => $validPng,
        ], ['Accept' => 'application/json'])->assertCreated();

        $signedUrl = $created->json('data.signed_photo_url');
        $assetId = $created->json('data.id');
        $this->assertNotEmpty($signedUrl);
        $this->get($signedUrl)->assertOk();
        $this->get("/api/v1/assets/{$assetId}/photo")->assertForbidden();
    }
}
