<?php

declare(strict_types=1);

namespace Tests\Feature\AppApi\Auth\EmailLogin;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class ForgotPasswordTest extends TestCase
{
    use RefreshDatabase;

    public function setUp(): void
    {
        parent::setUp();
        // Set up any required state here

        Mail::fake();
    }

    public function test_forgot_password_sends_otp_to_existing_email(): void
    {
        $user = User::factory()->create();

        $response = $this->postJson(route('api-auth.email_login.forgotpassword'), [
            'email' => $user->email,
        ]);

        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
                'message' => 'Please check your email for the code.',
            ]);

        Mail::assertQueued(\App\Mail\Api\Auth\ResetPassword::class, function ($mail) use ($user) {
            return $mail->hasTo($user->email) && $mail->queue === 'emails';
        });
    }

    public function test_forgot_password_with_nonexistent_email_returns_error(): void
    {
        $response = $this->postJson(route('api-auth.email_login.forgotpassword'), [
            'email' => 'notfound@gmail.com',
        ]);

        $response->assertStatus(404)
            ->assertJson([
                'success' => false,
                'message' => 'This email does not exist.',
            ]);
    }

    public function test_forgot_password_with_invalid_email_format_fails_validation(): void
    {
        $response = $this->postJson(route('api-auth.email_login.forgotpassword'), [
            'email' => 'invalid-email',
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['email']);
    }

    public function test_forgot_password_with_missing_email_fails_validation(): void
    {
        $response = $this->postJson(route('api-auth.email_login.forgotpassword'), []);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['email']);
    }
}
