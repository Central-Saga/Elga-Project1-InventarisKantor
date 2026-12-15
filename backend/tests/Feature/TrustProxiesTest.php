<?php

namespace Tests\Feature;

use Tests\TestCase;

class TrustProxiesTest extends TestCase
{
    public function test_forwarded_client_ip_is_trusted_behind_proxy(): void
    {
        $response = $this->withHeaders([
            'X-Forwarded-For' => '203.0.113.10',
            'X-Forwarded-Proto' => 'https',
        ])->get('/api/v1/health');

        $response->assertOk();
        $this->assertSame('203.0.113.10', request()->ip());
        $this->assertTrue(request()->isSecure());
    }
}
