<?php

namespace Tests\Unit;

use Tests\TestCase;

class CacheAndRedisConfigTest extends TestCase
{
    public function test_compose_files_define_redis_with_healthcheck_and_shared_drivers(): void
    {
        $root = dirname(__DIR__, 3);

        foreach (['compose.yaml', 'compose.prod.yaml'] as $file) {
            $content = file_get_contents("{$root}/{$file}");
            $this->assertIsString($content);
            $this->assertStringContainsString('redis:', $content);
            $this->assertStringContainsString('redis-cli', $content);
            $this->assertStringContainsString('SESSION_DRIVER: database', $content);
            $this->assertStringContainsString('CACHE_STORE: database', $content);
            $this->assertStringContainsString('QUEUE_CONNECTION: database', $content);
        }
    }

    public function test_cache_config_has_prefix_ttl_and_failover_stores(): void
    {
        $this->assertNotEmpty(config('cache.prefix'));
        $this->assertGreaterThan(0, config('cache.ttl'));
        $this->assertSame(['redis', 'database', 'array'], config('cache.stores.failover.stores'));
    }
}
