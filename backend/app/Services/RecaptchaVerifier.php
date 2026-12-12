<?php

namespace App\Services;

use Illuminate\Http\Client\Factory as HttpFactory;
use Illuminate\Validation\ValidationException;
use RuntimeException;

class RecaptchaVerifier
{
    public function __construct(private HttpFactory $http)
    {
    }

    public function verify(string $token, string $ipAddress = ''): void
    {
        $secret = (string) config('services.recaptcha.secret');

        if ($secret === '') {
            throw new RuntimeException('reCAPTCHA is not configured.');
        }

        $response = $this->http
            ->asForm()
            ->timeout(10)
            ->post('https://www.google.com/recaptcha/api/siteverify', [
                'secret' => $secret,
                'response' => $token,
                'remoteip' => $ipAddress,
            ]);

        $result = $response->json();
        $minimumScore = (float) config('services.recaptcha.minimum_score', 0.5);
        $expectedAction = (string) config('services.recaptcha.action', 'contact');

        if (
            ! $response->successful()
            || ! ($result['success'] ?? false)
            || (float) ($result['score'] ?? 0) < $minimumScore
            || ($result['action'] ?? '') !== $expectedAction
        ) {
            throw ValidationException::withMessages([
                'recaptcha_token' => 'Security verification failed. Please try again.',
            ]);
        }
    }
}
