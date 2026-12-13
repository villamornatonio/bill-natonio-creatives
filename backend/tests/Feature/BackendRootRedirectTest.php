<?php

namespace Tests\Feature;

use Tests\TestCase;

class BackendRootRedirectTest extends TestCase
{
    public function test_backend_root_redirects_to_the_frontend(): void
    {
        config()->set('app.frontend_url', 'https://billnatonio.photo');

        $this->get('/')
            ->assertRedirect('https://billnatonio.photo/');
    }
}
