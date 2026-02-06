<?php

declare(strict_types=1);

namespace Tests\Feature\AppApi\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\URL;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class ApiVerifyEmailControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_email_can_be_verified_successfully(): void
    {
        $user = User::factory()->unverified()->create();
        Sanctum::actingAs($user);

        $verificationUrl = URL::temporarySignedRoute(
            'api-auth.verification.verify',
            now()->addMinutes(60),
            [
                'id' => $user->getKey(),
                'hash' => sha1($user->getEmailForVerification()),
            ]
        );

        $response = $this->getJson($verificationUrl);

        $response->assertOk();
        $response->assertJson([
            'success' => true,
            'status' => 'Success',
            'message' => __('Email verified successfully.'),
        ]);
        $this->assertNotNull($user->fresh()->email_verified_at);
        $this->assertTrue($user->fresh()->hasVerifiedEmail());
    }

    public function test_email_already_verified_returns_error(): void
    {
        $user = User::factory()->create([
            'email_verified_at' => now(),
        ]);
        Sanctum::actingAs($user);

        $verificationUrl = URL::temporarySignedRoute(
            'api-auth.verification.verify',
            now()->addMinutes(60),
            [
                'id' => $user->getKey(),
                'hash' => sha1($user->getEmailForVerification()),
            ]
        );

        $response = $this->getJson($verificationUrl);

        $response->assertStatus(400);
        $response->assertJson([
            'success' => false,
            'status' => 'Error',
            'message' => __('Email already verified.'),
        ]);
    }

    public function test_invalid_hash_returns_forbidden(): void
    {
        $user = User::factory()->unverified()->create();
        Sanctum::actingAs($user);

        $verificationUrl = URL::temporarySignedRoute(
            'api-auth.verification.verify',
            now()->addMinutes(60),
            [
                'id' => $user->getKey(),
                'hash' => sha1('wrong-email@gmail.com'),
            ]
        );

        $response = $this->getJson($verificationUrl);

        $response->assertForbidden();
    }

    public function test_unauthenticated_user_cannot_verify_email(): void
    {
        $user = User::factory()->unverified()->create();

        $verificationUrl = URL::temporarySignedRoute(
            'api-auth.verification.verify',
            now()->addMinutes(60),
            [
                'id' => $user->getKey(),
                'hash' => sha1($user->getEmailForVerification()),
            ]
        );

        $response = $this->getJson($verificationUrl);

        $response->assertUnauthorized();
    }
}
