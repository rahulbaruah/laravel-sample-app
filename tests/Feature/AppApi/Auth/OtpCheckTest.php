<?php

declare(strict_types=1);

namespace Tests\Feature\AppApi\Auth;

use App\Actions\Auth\ApiRegister\PhoneOtpTokenCheckAction;
use App\Exceptions\AuthExceptions\InvalidTokenException;
use App\Exceptions\AuthExceptions\RevokedTokenException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Mockery;
use Tests\TestCase;

class OtpCheckTest extends TestCase
{
    use RefreshDatabase, WithFaker;

    public function tearDown(): void
    {
        Mockery::close();
        parent::tearDown();
    }

    /**
     * Test OTP check with valid token and phone.
     */
    public function test_otp_check_with_valid_token_and_phone(): void
    {
        $phone = $this->faker->phoneNumber();
        $token = 'valid-token';

        $mock = Mockery::mock(PhoneOtpTokenCheckAction::class);
        $mock->shouldReceive('execute')
            ->once()
            ->with($token, $phone)
            ->andReturnTrue();

        /** @disregard P1014 Undefined method */
        $this->app->instance(PhoneOtpTokenCheckAction::class, $mock);

        $payload = [
            'token' => $token,
            'phone' => $phone,
        ];

        $response = $this->postJson(route('api-auth.phone_otp_check'), $payload);

        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
                'status' => 'Success',
                'message' => 'Token verified successfully.',
            ]);
    }

    /**
     * Test OTP check with invalid token.
     */
    public function test_otp_check_with_invalid_token(): void
    {
        $phone = $this->faker->phoneNumber();
        $token = 'invalid-token';

        $mock = Mockery::mock(PhoneOtpTokenCheckAction::class);
        $mock->shouldReceive('execute')
            ->once()
            ->with($token, $phone)
            ->andThrow(InvalidTokenException::invalidToken());

        /** @disregard P1014 Undefined method */
        $this->app->instance(PhoneOtpTokenCheckAction::class, $mock);

        $payload = [
            'token' => $token,
            'phone' => $phone,
        ];

        $response = $this->postJson(route('api-auth.phone_otp_check'), $payload);

        $response->assertStatus(500);
    }

    /**
     * Test OTP check with revoked token.
     */
    public function test_otp_check_with_revoked_token(): void
    {
        $phone = $this->faker->phoneNumber();
        $token = 'revoked-token';

        $mock = Mockery::mock(PhoneOtpTokenCheckAction::class);
        $mock->shouldReceive('execute')
            ->once()
            ->with($token, $phone)
            ->andThrow(RevokedTokenException::revokedToken());

        /** @disregard P1014 Undefined method */
        $this->app->instance(PhoneOtpTokenCheckAction::class, $mock);

        $payload = [
            'token' => $token,
            'phone' => $phone,
        ];

        $response = $this->postJson(route('api-auth.phone_otp_check'), $payload);

        $response->assertStatus(500);
    }

    /**
     * Test OTP check with phone not matching token (returns 404).
     */
    public function test_otp_check_with_phone_not_matching_token(): void
    {
        $phone = $this->faker->phoneNumber();
        $token = 'valid-token-but-wrong-phone';

        $mock = Mockery::mock(PhoneOtpTokenCheckAction::class);
        $mock->shouldReceive('execute')
            ->once()
            ->with($token, $phone)
            ->andReturnFalse();

        /** @disregard P1014 Undefined method */
        $this->app->instance(PhoneOtpTokenCheckAction::class, $mock);

        $payload = [
            'token' => $token,
            'phone' => $phone,
        ];

        $response = $this->postJson(route('api-auth.phone_otp_check'), $payload);

        $response->assertStatus(404)
            ->assertJson([
                'success' => false,
                'status' => 'Error',
            ]);
    }

    /**
     * Test OTP check with missing required fields (validation error).
     */
    public function test_otp_check_with_missing_fields(): void
    {
        $response = $this->postJson(route('api-auth.phone_otp_check'), []);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['token', 'phone']);
    }
}
