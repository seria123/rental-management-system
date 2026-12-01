<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Mail\Mailer;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Password;
use Tests\TestCase;

class MailDeliveryTest extends TestCase
{
    use RefreshDatabase;

    public function test_resend_mailer_is_configured_and_resolves(): void
    {
        $this->assertSame('resend', config('mail.mailers.resend.transport'));

        config(['services.resend.key' => 'test-key']);

        $this->assertInstanceOf(Mailer::class, Mail::mailer('resend'));
    }

    public function test_password_reset_email_is_dispatched(): void
    {
        Notification::fake();

        $user = User::factory()->create([
            'email' => 'reset@example.com',
            'status' => 'active',
        ]);

        $status = Password::sendResetLink(['email' => 'reset@example.com']);

        $this->assertSame(Password::RESET_LINK_SENT, $status);
        Notification::assertSentTo($user, ResetPassword::class);
    }
}