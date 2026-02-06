<?php

declare(strict_types=1);

namespace Tests\Feature\AppApi\Auth\EmailLogin;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class ApiEmailResendPinTest extends TestCase
{
    use RefreshDatabase;

    public function setUp(): void
    {
        parent::setUp();
        // Set up any required state here

        Mail::fake();
    }

    public function test_resend_pin_successful_for_existing_email(): void
    {
        $user = User::factory()->create();

        $response = $this->postJson(route('api-auth.email_login.resendpin'), [
            'email' => $user->email,
        ]);

        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
                'message' => __('Verification mail has been resent.'),
            ]);

        Mail::assertQueued(\App\Mail\Api\Auth\ResetPassword::class, function ($mail) use ($user) {
            return $mail->hasTo($user->email) && $mail->queue === 'emails';
        });
    }

    public function test_resend_pin_fails_for_nonexistent_email(): void
    {
        $response = $this->postJson(route('api-auth.email_login.resendpin'), [
            'email' => 'nonexistent@gmail.com',
        ]);

        $response->assertStatus(404)
            ->assertJson([
                'success' => false,
            ]);
    }

    public function test_resend_pin_fails_for_invalid_email_format(): void
    {
        $response = $this->postJson(route('api-auth.email_login.resendpin'), [
            'email' => 'not-an-email',
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['email']);
    }

    public function test_resend_pin_fails_for_missing_email(): void
    {
        $response = $this->postJson(route('api-auth.email_login.resendpin'), []);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['email']);
    }
}
