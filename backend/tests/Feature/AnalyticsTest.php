<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class AnalyticsTest extends TestCase
{
    use RefreshDatabase;

    public function test_analytics_batch_is_aggregated_without_raw_visit_rows(): void
    {
        $visitorId = fake()->uuid();

        $response = $this->postJson('/api/v1/analytics', [
            'visitor_id' => $visitorId,
            'events' => [
                [
                    'path' => '/#portfolio',
                    'referrer' => 'https://www.google.com/search?q=photographer',
                    'occurred_at' => now()->toIso8601String(),
                ],
                [
                    'path' => '/#portfolio',
                    'referrer' => 'https://www.google.com/search?q=photographer',
                    'occurred_at' => now()->addSecond()->toIso8601String(),
                ],
                [
                    'path' => '/#about',
                    'referrer' => null,
                    'occurred_at' => now()->addSeconds(2)->toIso8601String(),
                ],
            ],
        ]);

        $response->assertAccepted()->assertJsonPath('accepted', 3);
        $this->assertDatabaseHas('analytics_page_daily', [
            'date' => now()->toDateString(),
            'path' => '/#portfolio',
            'page_views' => 2,
        ]);
        $this->assertDatabaseHas('analytics_page_daily', [
            'date' => now()->toDateString(),
            'path' => '/#about',
            'page_views' => 1,
        ]);
        $this->assertDatabaseCount('analytics_page_daily', 2);
        $this->assertDatabaseCount('analytics_visitor_daily', 2);
        $this->assertDatabaseHas('analytics_referrer_daily', [
            'referrer_host' => 'www.google.com',
            'visits' => 2,
        ]);
        $this->assertSame(64, strlen((string) DB::table('analytics_visitor_daily')->value('visitor_hash')));
    }

    public function test_repeated_batch_adds_views_without_duplicating_visitor_counts(): void
    {
        $payload = [
            'visitor_id' => fake()->uuid(),
            'events' => [[
                'path' => '/',
                'referrer' => null,
                'occurred_at' => now()->toIso8601String(),
            ]],
        ];

        $this->postJson('/api/v1/analytics', $payload)->assertAccepted();
        $this->postJson('/api/v1/analytics', $payload)->assertAccepted();

        $this->assertDatabaseHas('analytics_page_daily', ['page_views' => 2]);
        $this->assertDatabaseCount('analytics_visitor_daily', 1);
    }
}
