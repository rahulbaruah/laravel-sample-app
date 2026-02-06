<?php
declare(strict_types=1);

namespace Tests\Feature\AppApi\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class LoginCheckPhoneTest extends TestCase
{
    use RefreshDatabase, WithFaker;

    /**
     * Test login_check_phone route returns expected response.
     */
    public function test_login_check_phone_route_without_existing_phone(): void
    {
        $payload = [
            'phone' => $this->faker->phoneNumber(),
        ];

        $response = $this->postJson(route('api-auth.login_check_phone'), $payload);

        $response->assertStatus(404)
                ->assertJson([
                    'success' => false,
                    'status' => 'Error',
                    'message' => 'Phone number does not exist. Sign up for new account.',
                ]);
    }

    public function test_login_check_phone_route_with_existing_phone(): void
    {
        $user = User::factory()->create();
        $existingPhone = $user->phone;

        $payload = [
            'phone' => $existingPhone,
        ];

        $response = $this->postJson(route('api-auth.login_check_phone'), $payload);

        $response->assertStatus(200)
                ->assertJson([
                    'success' => true,
                    'status' => 'Success',
                    'message' => 'Phone check successful.',
                ]);
    }
}
