<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\Cache;
use Tests\TestCase;

class ReadinessEndpointTest extends TestCase
{
    public function test_readiness_endpoint_is_private(): void
    {
        config()->set('app.readiness_token', 'secret-token');

        $this->getJson('/api/ready')->assertNotFound();
    }

    public function test_readiness_endpoint_checks_application_dependencies(): void
    {
        config()->set('app.readiness_token', 'secret-token');
        Cache::shouldReceive('put')->once()->andReturnTrue();
        Cache::shouldReceive('pull')->once()->andReturn('ok');

        $this->withHeader('X-Readiness-Token', 'secret-token')
            ->getJson('/api/ready')
            ->assertOk()
            ->assertJsonPath('ready', true);
    }
}
