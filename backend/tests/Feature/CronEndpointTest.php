<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\Artisan;
use Tests\TestCase;

class CronEndpointTest extends TestCase
{
    public function test_analytics_prune_cron_is_private(): void
    {
        config()->set('app.cron_secret', 'secret-cron');

        $this->getJson('/api/cron/analytics-prune')->assertNotFound();
    }

    public function test_analytics_prune_runs_with_vercel_bearer_token(): void
    {
        config()->set('app.cron_secret', 'secret-cron');
        Artisan::shouldReceive('call')->once()->with('analytics:prune');
        Artisan::shouldReceive('output')->once()->andReturn('Pruned analytics data.');

        $this->withToken('secret-cron')
            ->getJson('/api/cron/analytics-prune')
            ->assertOk()
            ->assertJsonPath('status', 'ok')
            ->assertJsonPath('output', 'Pruned analytics data.');
    }
}
