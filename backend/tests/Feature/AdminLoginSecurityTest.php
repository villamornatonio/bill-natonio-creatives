<?php

namespace Tests\Feature;

use App\Http\Middleware\SecurityHeaders;
use App\Models\User;
use App\Security\AdminLoginThrottle;
use Filament\Facades\Filament;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Symfony\Component\HttpFoundation\Response;
use Tests\TestCase;

class AdminLoginSecurityTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        RateLimiter::clear('admin-login:'.hash('sha256', 'admin@example.com|127.0.0.1'));
    }

    public function test_admin_login_is_throttled_per_email_and_ip(): void
    {
        $throttle = app(AdminLoginThrottle::class);

        for ($attempt = 0; $attempt < 5; $attempt++) {
            $this->assertTrue($throttle->attempt('admin@example.com', '127.0.0.1'));
        }

        $this->assertFalse($throttle->attempt('admin@example.com', '127.0.0.1'));
        $this->assertGreaterThan(0, $throttle->availableIn('admin@example.com', '127.0.0.1'));
        $this->assertTrue($throttle->attempt('another@example.com', '127.0.0.1'));
        $this->assertTrue($throttle->attempt('admin@example.com', '127.0.0.2'));
    }

    public function test_successful_login_can_clear_the_credential_throttle(): void
    {
        $throttle = app(AdminLoginThrottle::class);

        for ($attempt = 0; $attempt < 5; $attempt++) {
            $throttle->attempt('admin@example.com', '127.0.0.1');
        }

        $throttle->clear('ADMIN@example.com', '127.0.0.1');

        $this->assertTrue($throttle->attempt('admin@example.com', '127.0.0.1'));
    }

    public function test_admin_responses_include_browser_security_headers(): void
    {
        $response = $this->get('/admin/login');

        $response->assertOk();
        $response->assertHeader('X-Content-Type-Options', 'nosniff');
        $response->assertHeader('X-Frame-Options', 'DENY');
        $response->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin');
        $response->assertHeader('Permissions-Policy', 'camera=(), microphone=(), geolocation=()');
    }

    public function test_secure_admin_responses_enable_hsts(): void
    {
        $request = Request::create('https://example.test/admin/login');
        $response = app(SecurityHeaders::class)->handle(
            $request,
            fn (): Response => new Response,
        );

        $this->assertTrue($request->isSecure());
        $this->assertSame(
            'max-age=31536000; includeSubDomains',
            $response->headers->get('Strict-Transport-Security'),
        );
    }

    public function test_users_can_access_the_admin_panel_in_production(): void
    {
        $user = new User;
        $panel = Filament::getPanel('admin');

        $this->assertNotNull($panel);
        $this->assertTrue($user->canAccessPanel($panel));
    }
}
