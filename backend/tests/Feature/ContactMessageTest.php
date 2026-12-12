<?php

namespace Tests\Feature;

use App\Mail\ContactMessageConfirmation;
use App\Mail\ContactMessageNotification;
use App\Models\ContactMessage;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class ContactMessageTest extends TestCase
{
    use RefreshDatabase;

    public function test_contact_message_is_stored_and_both_emails_are_sent(): void
    {
        config()->set('services.recaptcha.secret', 'test-secret');
        config()->set('services.recaptcha.minimum_score', 0.5);
        config()->set('services.recaptcha.action', 'contact');
        config()->set('mail.admin_address', 'admin@example.com');
        Mail::fake();
        Http::fake([
            'https://www.google.com/recaptcha/api/siteverify' => Http::response([
                'success' => true,
                'score' => 0.9,
                'action' => 'contact',
            ]),
        ]);

        $response = $this->postJson('/api/v1/contact', [
            'name' => 'Jane Smith',
            'email' => 'jane@example.com',
            'phone' => '+64 21 123 4567',
            'subject' => 'Wedding photography',
            'message' => 'I would like to discuss photography for our wedding.',
            'website' => '',
            'recaptcha_token' => 'verified-token',
        ]);

        $response
            ->assertCreated()
            ->assertJsonPath('message', 'Thanks for your message. I will be in touch soon.')
            ->assertJsonMissingPath('email_warnings');

        $message = ContactMessage::query()->sole();
        $this->assertSame('Jane Smith', $message->name);
        $this->assertNotNull($message->admin_notified_at);
        $this->assertNotNull($message->confirmation_sent_at);

        Mail::assertSent(ContactMessageNotification::class, fn ($mail) => $mail->hasTo('admin@example.com'));
        Mail::assertSent(ContactMessageConfirmation::class, fn ($mail) => $mail->hasTo('jane@example.com'));
    }

    public function test_failed_recaptcha_does_not_store_or_email_a_message(): void
    {
        config()->set('services.recaptcha.secret', 'test-secret');
        Mail::fake();
        Http::fake([
            'https://www.google.com/recaptcha/api/siteverify' => Http::response([
                'success' => false,
                'score' => 0.1,
                'action' => 'contact',
            ]),
        ]);

        $response = $this->postJson('/api/v1/contact', [
            'name' => 'Spam Bot',
            'email' => 'spam@example.com',
            'message' => 'This is an automated spam message.',
            'recaptcha_token' => 'rejected-token',
        ]);

        $response->assertUnprocessable();
        $this->assertDatabaseCount('contact_messages', 0);
        Mail::assertNothingSent();
    }

    public function test_contact_rejects_markup_and_blocks_duplicate_bursts(): void
    {
        config()->set('services.recaptcha.secret', 'test-secret');
        Mail::fake();
        Http::fake([
            'https://www.google.com/recaptcha/api/siteverify' => Http::response([
                'success' => true,
                'score' => 0.9,
                'action' => 'contact',
            ]),
        ]);

        $markup = $this->postJson('/api/v1/contact', [
            'name' => '<script>alert(1)</script>',
            'email' => 'sanitized@example.com',
            'message' => 'This is a valid length message.',
            'recaptcha_token' => 'verified-token',
        ]);

        $markup->assertCreated();
        $this->assertSame(
            'alert(1)',
            ContactMessage::query()->latest('id')->value('name'),
        );

        $payload = [
            'name' => 'Safe Visitor',
            'email' => 'safe@example.com',
            'message' => 'This is a valid length message.',
            'recaptcha_token' => 'verified-token',
        ];

        $this->postJson('/api/v1/contact', $payload)->assertCreated();
        $this->postJson('/api/v1/contact', $payload)->assertCreated();
        $this->postJson('/api/v1/contact', $payload)->assertTooManyRequests()
            ->assertHeader('Retry-After');
    }
}
