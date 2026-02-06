<?php

declare(strict_types=1);

namespace Tests\Feature\Admin;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminUserControllerTest extends TestCase
{
    use RefreshDatabase;

    protected $seed = true;

    protected function setUp(): void
    {
        parent::setUp();
        $adminUser = config('admin-users')[0]; //Super Admin User

        /** @var \Illuminate\Contracts\Auth\Authenticatable $admin */
        $admin = User::where('email', 'LIKE', $adminUser['email'])->first();
        if ($admin) {
            $this->actingAs($admin, 'sanctum');
        }
    }

    public function test_admin_can_list_users(): void
    {
        $response = $this->getJson(route('admin-api.users.users.index'));
        $response->assertOk();
        $response->assertJsonStructure([
            'data' => [
                '*' => ['id', 'name', 'email', 'phone', 'role', 'gender'],
            ],
        ]);
    }

    public function test_admin_can_create_user(): void
    {
        $payload = [
            'name' => 'Test User',
            'email' => fake()->unique()->safeEmail(),
            'phone' => '1234567890',
            'password' => 'password',
            'password_confirmation' => 'password',
            'gender' => 'male',
        ];

        $response = $this->postJson(route('admin-api.users.users.store'), $payload);
        // $response->assertCreated();
        $response->assertOk();

        $response->assertJsonFragment([
            'message' => 'User created successfully.',
        ]);

        $this->assertDatabaseHas('users', [
            'email' => $payload['email'],
        ]);
    }

        public function test_admin_cannot_create_user_with_disposable_email(): void
        {
            $payload = [
                'name' => 'Disposable User',
                'email' => 'user@test.com',
                'phone' => '1234567890',
                'password' => 'password',
                'password_confirmation' => 'password',
                'gender' => 'male',
            ];

            $response = $this->postJson(route('admin-api.users.users.store'), $payload);
            $response->assertStatus(422);
            $response->assertJsonValidationErrors(['email']);
            $this->assertDatabaseMissing('users', [
                'email' => 'user@test.com',
            ]);
        }

    public function test_admin_can_edit_user(): void
    {
        $user = User::factory()->create();

        $payload = [
            'name' => 'Updated Name',
            'email' => fake()->unique()->safeEmail(),
            'phone' => '1234567890',
            'gender' => 'female',
        ];

        $response = $this->putJson(route('admin-api.users.users.update', $user->id), $payload);
        $response->assertOk();

        $response->assertJsonFragment([
            'message' => 'User updated successfully.',
        ]);

        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'name' => 'Updated Name',
            'email' => $payload['email'],
            'phone' => '1234567890',
            'gender' => 'female',
        ]);
    }

    public function test_admin_can_delete_user(): void
    {
        $user = User::factory()->create();

        $response = $this->deleteJson(route('admin-api.users.users.destroy', $user->id));
        // $response->assertNoContent();
        $response->assertOk();

        $response->assertJsonFragment([
            'message' => 'User deleted successfully.',
        ]);

        // $this->assertDatabaseMissing('users', [
        //     'id' => $user->id,
        // ]);

        $this->assertSoftDeleted($user);
    }
}
