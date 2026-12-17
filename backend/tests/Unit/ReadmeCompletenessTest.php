<?php

namespace Tests\Unit;

use PHPUnit\Framework\TestCase;

class ReadmeCompletenessTest extends TestCase
{
    public function test_readme_documents_zero_to_login_steps(): void
    {
        $readme = file_get_contents(dirname(__DIR__, 3).'/README.md');
        $this->assertIsString($readme);
        $this->assertStringContainsString('cp .env.example .env', $readme);
        $this->assertStringContainsString('podman compose up --build -d', $readme);
        $this->assertStringContainsString('docker compose up --build -d', $readme);
        $this->assertStringContainsString('php artisan migrate --seed', $readme);
        $this->assertStringContainsString('http://localhost:3000/login', $readme);
        $this->assertStringContainsString('/api/v1/health', $readme);
    }
}
