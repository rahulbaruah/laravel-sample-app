<?php

declare(strict_types=1);

namespace Tests\Feature\AppApi\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Tests\TestCase;

class RegisterTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Event::fake();

        Mail::fake();
    }

    public function test_successful_registration_returns_auth_token()
    {
        $payload = [
            'name' => 'Test User',
            'email' => 'testuser'.Str::random(5).'@gmail.com',
            'phone' => '999999'.rand(1000, 9999),
            'phone_country_data' => null,
            'password' => 'password123',
            'gender' => 'male',
        ];

        $response = $this->postJson(route('api-auth.register'), $payload);

        Event::assertDispatched(\App\Events\UserRegistered::class);

        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
                'status' => 'Success',
                'message' => 'Registration successful. Please check your email to verify.',
            ])
            ->assertJsonStructure([
                'data' => ['auth_token'],
            ]);
    }

    public function test_registration_fails_with_existing_email()
    {
        $existingUser = User::factory()->create();
        $payload = [
            'name' => 'Test User',
            'email' => $existingUser->email,
            'phone' => '888888'.rand(1000, 9999),
            'phone_country_data' => null,
            'password' => 'password123',
            'gender' => 'male',
        ];

        $response = $this->postJson(route('api-auth.register'), $payload);

        $response->assertStatus(422)
            ->assertJson([
                'message' => 'Email already exist. Please try to login or use a different email.',
            ]);
    }

    public function test_registration_fails_with_existing_phone()
    {
        $existingUser = User::factory()->create();
        $payload = [
            'name' => 'Test User',
            'email' => 'unique'.Str::random(5).'@gmail.com',
            'phone' => $existingUser->phone,
            'phone_country_data' => null,
            'password' => 'password123',
            'gender' => 'male',
        ];

        $response = $this->postJson(route('api-auth.register'), $payload);

        $response->assertStatus(422)
            ->assertJson([
                'message' => 'Phone number already exist. Please try to login or use a different phone number.',
            ]);
    }

    public function test_registration_fails_with_invalid_email_format()
    {
        $payload = [
            'name' => 'Test User',
            'email' => 'not-an-email',
            'phone' => '777777'.rand(1000, 9999),
            'phone_country_data' => null,
            'password' => 'password123',
            'gender' => 'male',
        ];

        $response = $this->postJson(route('api-auth.register'), $payload);

        $response->assertStatus(422);
    }

    public function test_registration_fails_with_invalid_gender()
    {
        $payload = [
            'name' => 'Test User',
            'email' => 'gender'.Str::random(5).'@gmail.com',
            'phone' => '666666'.rand(1000, 9999),
            'phone_country_data' => null,
            'password' => 'password123',
            'gender' => 'invalid',
        ];

        $response = $this->postJson(route('api-auth.register'), $payload);

        $response->assertStatus(422);
    }

    public function test_registration_fails_with_missing_required_fields()
    {
        $payload = [];

        $response = $this->postJson(route('api-auth.register'), $payload);

        $response->assertStatus(422);
    }
}
