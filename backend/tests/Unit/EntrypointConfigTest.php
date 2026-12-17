<?php

namespace Tests\Unit;

use PHPUnit\Framework\TestCase;

class EntrypointConfigTest extends TestCase
{
    public function test_entrypoint_uses_isolated_flag_for_migrations(): void
    {
        $script = file_get_contents(dirname(__DIR__, 2).'/docker-entrypoint.sh');
        $this->assertIsString($script);
        $this->assertStringContainsString('php artisan migrate --force --isolated', $script);
        $this->assertStringContainsString('RUN_MIGRATIONS', $script);
        $this->assertStringContainsString('php artisan storage:link', $script);
    }
}
