<?php

namespace Tests\Feature;

use Tests\TestCase;

class ErrorPageTest extends TestCase
{
    public function test_branded_server_error_page_is_available_without_leaking_debug_details(): void
    {
        $response = $this->view('errors.500');

        $response
            ->assertSee('Something went wrong.')
            ->assertSee('Back to homepage')
            ->assertSee('noindex, nofollow')
            ->assertDontSee('Stack trace')
            ->assertDontSee('APP_KEY');
    }

    public function test_branded_maintenance_page_offers_home_retry_and_refresh(): void
    {
        $response = $this->view('errors.503');

        $response
            ->assertSee('We will be back soon.')
            ->assertSee('Try homepage again')
            ->assertSee('http-equiv="refresh"', false)
            ->assertSee('noindex, nofollow');
    }
}
