<?php

namespace App\Filament\Pages\Auth;

use Filament\Auth\Pages\Login as BaseLogin;
use Filament\Auth\Http\Responses\Contracts\LoginResponse;
use App\Security\AdminLoginThrottle;
use Filament\Support\Components\Attributes\Exposed;
use Illuminate\Validation\ValidationException;

class Login extends BaseLogin
{
    #[Exposed]
    public function authenticate(): ?LoginResponse
    {
        $throttle = app(AdminLoginThrottle::class);
        $email = (string) ($this->data['email'] ?? 'unknown');
        $ip = (string) request()->ip();

        if (! $throttle->attempt($email, $ip)) {
            throw ValidationException::withMessages([
                'data.email' => sprintf(
                    'Too many login attempts. Please try again in %d seconds.',
                    $throttle->availableIn($email, $ip),
                ),
            ]);
        }

        $response = parent::authenticate();

        if ($response) {
            $throttle->clear($email, $ip);
        }

        return $response;
    }
}
