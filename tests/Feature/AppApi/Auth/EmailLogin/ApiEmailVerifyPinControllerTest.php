<?php

declare(strict_types=1);

namespace Tests\Feature\AppApi\Auth\EmailLogin;

use App\Models\User;
use App\Repositories\ApiAuth\PasswordResetsRepository;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ApiEmailVerifyPinControllerTest extends TestCase
{
    use RefreshDatabase;

    protected string $routeName = 'api-auth.email_login.verifypin';

    public function test_it_verifies_email_pin_and_returns_auth_token()
    {
        $user = User::factory()->create([
            'email_verified_at' => null,
        ]);

        $pin = '123456';
        $this->insertPinToPasswordReset($user->email, $pin);

        $response = $this->postJson(route($this->routeName), [
            'email' => $user->email,
            'pin' => $pin,
        ]);

        $response->assertStatus(200)
            ->assertJsonStructure([
                'data' => [
                    'auth_token',
                ],
            ]);
    }

    public function test_it_returns_404_for_invalid_pin()
    {
        $user = User::factory()->create([
            'email_verified_at' => null,
        ]);

        $this->insertPinToPasswordReset($user->email, '654321');

        $response = $this->postJson(route($this->routeName), [
            'email' => $user->email,
            'pin' => '000000',
        ]);

        $response->assertStatus(404)
            ->assertJson([
                'success' => false,
                'status' => 'Error',
            ]);
    }

    public function test_it_returns_404_for_nonexistent_user()
    {
        $response = $this->postJson(route($this->routeName), [
            'email' => 'notfound@example.com',
            'pin' => '123456',
        ]);

        $response->assertStatus(404)
            ->assertJson([
                'success' => false,
                'status' => 'Error',
            ]);
    }

    /**
     * Helper to insert pin into password resets repository.
     */
    protected function insertPinToPasswordReset(string $email, string $pin): void
    {
        $repo = app(PasswordResetsRepository::class);
        $repo->insertToken($email, $pin);
    }
}
