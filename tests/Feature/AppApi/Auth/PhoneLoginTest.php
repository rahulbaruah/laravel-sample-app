<?php

declare(strict_types=1);

namespace Tests\Feature\AppApi\Auth;

use App\Actions\Auth\ApiLogin\PhoneOtpLoginApiAction;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Mockery;
use Tests\TestCase;

class PhoneLoginTest extends TestCase
{
    use RefreshDatabase, WithFaker;

    public function tearDown(): void
    {
        Mockery::close();
        parent::tearDown();
    }

    /**
     * Test phone login with valid password.
     */
    public function test_phone_login_with_valid_password(): void
    {
        // bcrypt done in User model
        $user = User::factory()->create([
            'phone' => '1234567890',
            'password' => 'password123',
        ]);

        $response = $this->postJson(route('api-auth.phone_login'), [
            'phone' => $user->phone,
            'password' => 'password123',
        ]);

        $response->assertStatus(200)
            ->assertJsonStructure([
                'data' => [
                    'auth_token',
                ],
            ]);
    }

    /**
     * Test phone login with invalid password.
     */
    public function test_phone_login_with_invalid_password(): void
    {
        // bcrypt done in User model
        $user = User::factory()->create([
            'phone' => '1234567890',
            'password' => 'password123',
        ]);

        $response = $this->postJson(route('api-auth.phone_login'), [
            'phone' => $user->phone,
            'password' => 'wrongpassword',
        ]);

        $response->assertStatus(422)
            ->assertJson([
                'success' => false,
                'status' => 'Error',
            ]);
    }

    /**
     * Test phone login with OTP token (mocked).
     */
    public function test_phone_login_with_otp_token(): void
    {
        // $this->markTestIncomplete('OTP login test requires mocking external dependencies.');

        $phone = $this->faker->phoneNumber();
        $token = 'valid-otp-token';

        $mock = Mockery::mock(PhoneOtpLoginApiAction::class);

        $mock->shouldReceive('execute')
            ->once()
            ->with($token, $phone)
            ->andReturn('generated-auth-token');

        $this->app->instance(PhoneOtpLoginApiAction::class, $mock);

        $payload = [
            'login_token' => $token,
            'phone' => $phone,
        ];

        $response = $this->postJson(route('api-auth.phone_login'), $payload);

        $response->assertStatus(200)
            ->assertJson([
                'data' => [
                    'auth_token' => 'generated-auth-token',
                ],
            ]);
    }

    /**
     * Test phone login validation errors.
     */
    public function test_phone_login_validation_errors(): void
    {
        $response = $this->postJson(route('api-auth.phone_login'), []);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['phone']);
    }
}
