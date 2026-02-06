<?php

declare(strict_types=1);

namespace Tests\Feature\AppApi\Auth\EmailLogin;

use App\Models\User;
use Hash;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class ResetPasswordTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_reset_password_with_valid_data(): void
    {
        $user = User::factory()->create([
            'password' => 'oldpassword', //bcrypt executed in model
        ]);
        Sanctum::actingAs($user);

        $response = $this->postJson(route('api-auth.email_login.resetpassword'), [
            'password' => 'newpassword',
            'password_confirmation' => 'newpassword',
        ]);

        $response->assertOk();
        $response->assertJson([
            'message' => __('Password successfully changed.'),
        ]);
        $this->assertTrue(
            Hash::check('newpassword', $user->fresh()->password)
        );
    }

    public function test_guest_cannot_reset_password(): void
    {
        $response = $this->postJson(route('api-auth.email_login.resetpassword'), [
            'password' => 'newpassword',
            'password_confirmation' => 'newpassword',
        ]);

        $response->assertUnauthorized();
    }

    public function test_password_must_be_confirmed(): void
    {
        $user = User::factory()->create();
        Sanctum::actingAs($user);

        $response = $this->postJson(route('api-auth.email_login.resetpassword'), [
            'password' => 'newpassword',
            'password_confirmation' => 'wrongconfirmation',
        ]);

        $response->assertUnprocessable();
        $response->assertJsonValidationErrors('password');
    }

    public function test_password_must_be_at_least_6_characters(): void
    {
        $user = User::factory()->create();
        Sanctum::actingAs($user);

        $response = $this->postJson(route('api-auth.email_login.resetpassword'), [
            'password' => 'short',
            'password_confirmation' => 'short',
        ]);

        $response->assertUnprocessable();
        $response->assertJsonValidationErrors('password');
    }
}
