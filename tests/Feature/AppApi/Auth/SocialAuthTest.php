<?php

declare(strict_types=1);

namespace Tests\Feature\AppApi\Auth;

use App\Actions\Auth\GenerateUserAuthTokenAction;
use Exception;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Lang;
use Mockery;
use Tests\TestCase;

class SocialAuthTest extends TestCase
{
    use RefreshDatabase;

    public function tearDown(): void
    {
        Mockery::close();
        parent::tearDown();
    }

    public function test_social_auth_successful()
    {
        $mock = Mockery::mock(GenerateUserAuthTokenAction::class);
        $mock->shouldReceive('generateFromOAuthToken')
            ->once()
            ->with('valid_token', 'google')
            ->andReturn('mocked_auth_token');
        $this->app->instance(GenerateUserAuthTokenAction::class, $mock);

        $response = $this->postJson(route('api-auth.social_auth'), [
            'access_token' => 'valid_token',
            'provider' => 'google',
        ]);

        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
                'status' => 'Success',
                'message' => Lang::get('Authentication successful.'),
                'data' => [
                    'auth_token' => 'mocked_auth_token',
                ],
            ]);
    }

    public function test_social_auth_validation_error()
    {
        $response = $this->postJson(route('api-auth.social_auth'), [
            'access_token' => '',
            'provider' => 'invalid',
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['access_token', 'provider']);
    }

    public function test_social_auth_internal_exception()
    {
        $mock = Mockery::mock(GenerateUserAuthTokenAction::class);
        $mock->shouldReceive('generateFromOAuthToken')
            ->once()
            ->andThrow(new Exception('OAuth error'));
        $this->app->instance(GenerateUserAuthTokenAction::class, $mock);

        $response = $this->postJson(route('api-auth.social_auth'), [
            'access_token' => 'any_token',
            'provider' => 'google',
        ]);

        $response->assertStatus(500);
    }
}
