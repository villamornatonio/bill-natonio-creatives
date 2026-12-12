<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreContactMessageRequest;
use App\Mail\ContactMessageConfirmation;
use App\Mail\ContactMessageNotification;
use App\Models\ContactMessage;
use App\Services\RecaptchaVerifier;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use RuntimeException;
use Throwable;

class ContactMessageController extends Controller
{
    public function store(StoreContactMessageRequest $request, RecaptchaVerifier $recaptcha): JsonResponse
    {
        try {
            $recaptcha->verify($request->string('recaptcha_token')->toString(), $request->ip() ?? '');
        } catch (RuntimeException $exception) {
            report($exception);

            return response()->json([
                'message' => 'Contact is temporarily unavailable because security verification is not configured.',
            ], 503);
        }

        $submissionKey = 'contact-submission:' . hash(
            'sha256',
            Str::lower($request->string('email')->toString()) . '|' . $request->ip(),
        );

        if (RateLimiter::tooManyAttempts($submissionKey, 2)) {
            return response()->json([
                'message' => 'Please wait a few minutes before sending another message.',
            ], 429)->header('Retry-After', RateLimiter::availableIn($submissionKey));
        }

        RateLimiter::hit($submissionKey, 15 * 60);

        $contactMessage = ContactMessage::create([
            ...$request->safe()->except(['recaptcha_token', 'website']),
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        $emailWarnings = [];

        try {
            Mail::to(config('mail.admin_address'))->send(new ContactMessageNotification($contactMessage));
            $contactMessage->update(['admin_notified_at' => now()]);
        } catch (Throwable $exception) {
            $emailWarnings[] = 'admin_notification';
            Log::error('Failed to send contact message admin notification.', [
                'contact_message_id' => $contactMessage->id,
                'exception' => $exception,
            ]);
        }

        try {
            Mail::to($contactMessage->email)->send(new ContactMessageConfirmation($contactMessage));
            $contactMessage->update(['confirmation_sent_at' => now()]);
        } catch (Throwable $exception) {
            $emailWarnings[] = 'confirmation';
            Log::error('Failed to send contact message confirmation.', [
                'contact_message_id' => $contactMessage->id,
                'exception' => $exception,
            ]);
        }

        return response()->json([
            'message' => 'Thanks for your message. I will be in touch soon.',
        ], 201);
    }
}
