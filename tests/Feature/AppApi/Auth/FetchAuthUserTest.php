<?php
declare(strict_types=1);

namespace Tests\Feature\AppApi\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class FetchAuthUserTest extends TestCase
{
    use RefreshDatabase;

    protected $seed = true;

    protected User $user;

    protected function setUp(): void
    {
        parent::setUp();
        $this->user = User::factory()->create();
        Sanctum::actingAs($this->user);
    }

    /**
     * A basic feature test example.
     */
    public function test_fetch_auth_user(): void
    {
        $response = $this->getJson(route('api-auth.api-auth_user'));

        $response->assertStatus(200)
                ->assertJsonStructure([
                    'data' => [
                        'name',
                        'email_verified_flag',
                        'phone_verified_flag',
                        'user_permissions' => [],
                    ],
                ])
                ->assertJson([
                    'data' => [
                        'name' => $this->user->name,
                        'email_verified_flag' => (bool) ($this->user->email_verified_at ?? false),
                        'phone_verified_flag' => (bool) ($this->user->phone_verified_at ?? false),
                    ],
                ]);
    }
}
