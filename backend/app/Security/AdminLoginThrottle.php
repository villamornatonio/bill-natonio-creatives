<?php

namespace App\Security;

use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;

class AdminLoginThrottle
{
    public function attempt(string $email, string $ip): bool
    {
        $key = $this->key($email, $ip);

        if (RateLimiter::tooManyAttempts($key, 5)) {
            return false;
        }

        RateLimiter::hit($key, 10 * 60);

        return true;
    }

    public function availableIn(string $email, string $ip): int
    {
        return RateLimiter::availableIn($this->key($email, $ip));
    }

    public function clear(string $email, string $ip): void
    {
        RateLimiter::clear($this->key($email, $ip));
    }

    private function key(string $email, string $ip): string
    {
        return 'admin-login:' . hash('sha256', Str::lower($email) . '|' . $ip);
    }
}
