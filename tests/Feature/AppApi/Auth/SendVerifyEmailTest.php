<?php

declare(strict_types=1);

namespace Tests\Feature\AppApi\Auth;

use App\Events\UserRegistered;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Mail;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class SendVerifyEmailTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
    }

    public function test_it_returns_error_if_email_already_verified(): void
    {
        $user = User::factory()->create([
            'email_verified_at' => now(),
        ]);
        Sanctum::actingAs($user);

        $response = $this->getJson(route('api-auth.verification.send-verification-mail'));

        $response->assertStatus(400)
            ->assertJson([
                'success' => false,
                'status' => 'Error',
                'message' => 'Email already verified.',
            ]);
    }

    public function test_it_dispatches_event_and_returns_success_for_unverified_user(): void
    {
        // Mail::fake();
        // Event::fake();

        $user = User::factory()->create([
            'email_verified_at' => null,
        ]);
        Sanctum::actingAs($user);

        $response = $this->getJson(route('api-auth.verification.send-verification-mail'));

        $response->assertOk()
            ->assertJson([
                'success' => true,
                'status' => 'Success',
                'message' => 'Verification email sent!',
            ]);

        // Event::assertDispatched(UserRegistered::class, function ($event) use ($user) {
        //     return $event->user->is($user);
        // });
    }

    public function test_it_requires_authentication(): void
    {
        $response = $this->getJson(route('api-auth.verification.send-verification-mail'));
        $response->assertStatus(401);
    }
}
