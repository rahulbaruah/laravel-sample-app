<?php

declare(strict_types=1);

namespace Tests\Feature\AppApi\UserShippingAddress;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class ApiUserShippingAddressTest extends TestCase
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

    public function test_index_returns_user_shipping_addresses()
    {
        $response = $this->getJson(route('api-user_address.user_shipping_address.index'));
        $response->assertOk();
        $response->assertJsonStructure(['data']);
    }

    public function test_store_creates_user_shipping_address()
    {
        $payload = [
            'shipping_name' => 'John Doe',
            'shipping_address_line_1' => '123 Main St',
            'shipping_address_line_2' => 'Apt 4',
            'shipping_landmark' => 'Near Park',
            'shipping_phone' => '1234567890',
            'shipping_phone_alt' => '0987654321',
            'shipping_state' => 'State',
            'shipping_city' => 'City',
            'shipping_pin_code' => '123456',
            'shipping_country' => 'Country',
            'ship_bill_diff' => true,
            'billing_name' => 'Jane Doe',
            'billing_address_line_1' => '456 Other St',
            'billing_address_line_2' => 'Suite 5',
            'billing_phone' => '1112223333',
            'billing_state' => 'OtherState',
            'billing_city' => 'OtherCity',
            'billing_pin_code' => '654321',
            'billing_country' => 'OtherCountry',
            'company_name' => 'Acme Inc',
            'gst_no' => 'GST12345',
            'default' => true,
        ];
        $response = $this->postJson(route('api-user_address.user_shipping_address.store'), $payload);
        $response->assertOk();
        $response->assertJsonFragment(['message' => 'Shipping address added successfully.']);

        // Assert database has the created record
        $this->assertDatabaseHas('user_shipping_addresses', [
            'user_id' => $this->user->id,
            'shipping_name' => 'John Doe',
            'shipping_address_line_1' => '123 Main St',
            'shipping_address_line_2' => 'Apt 4',
            'shipping_landmark' => 'Near Park',
            'shipping_phone' => '1234567890',
            'shipping_phone_alt' => '0987654321',
            'shipping_state' => 'State',
            'shipping_city' => 'City',
            'shipping_pin_code' => 123456,
            'shipping_country' => 'Country',
            'ship_bill_diff' => true,
            'billing_name' => 'Jane Doe',
            'billing_address_line_1' => '456 Other St',
            'billing_address_line_2' => 'Suite 5',
            'billing_phone' => '1112223333',
            'billing_state' => 'OtherState',
            'billing_city' => 'OtherCity',
            'billing_pin_code' => 654321,
            'billing_country' => 'OtherCountry',
            'company_name' => 'Acme Inc',
            'gst_no' => 'GST12345',
            'default' => true,
        ]);
    }

    public function test_show_returns_user_shipping_address()
    {
        $payload = [
            'shipping_name' => 'John Doe',
            'shipping_address_line_1' => '123 Main St',
            'shipping_state' => 'State',
            'shipping_city' => 'City',
            'shipping_pin_code' => '123456',
            'shipping_country' => 'Country',
            'shipping_phone' => '1234567890',
        ];
        $storeResponse = $this->postJson(route('api-user_address.user_shipping_address.store'), $payload);
        $storeResponse->assertOk();
        $id = $storeResponse->json('data.id') ?? 1;
        $response = $this->getJson(route('api-user_address.user_shipping_address.show', $id));
        $response->assertOk();
        $response->assertJsonStructure(['data']);
    }

    public function test_edit_returns_user_shipping_address()
    {
        $payload = [
            'shipping_name' => 'John Doe',
            'shipping_address_line_1' => '123 Main St',
            'shipping_state' => 'State',
            'shipping_city' => 'City',
            'shipping_pin_code' => '123456',
            'shipping_country' => 'Country',
            'shipping_phone' => '1234567890',
        ];
        $storeResponse = $this->postJson(route('api-user_address.user_shipping_address.store'), $payload);
        $storeResponse->assertOk();
        $id = $storeResponse->json('data.id') ?? 1;
        $response = $this->getJson(route('api-user_address.user_shipping_address.edit', $id));
        $response->assertOk();
        $response->assertJsonStructure(['data']);
    }

    public function test_update_modifies_user_shipping_address()
    {
        $payload = [
            'shipping_name' => 'John Doe',
            'shipping_address_line_1' => '123 Main St',
            'shipping_state' => 'State',
            'shipping_city' => 'City',
            'shipping_pin_code' => '123456',
            'shipping_country' => 'Country',
            'shipping_phone' => '1234567890',
        ];
        $storeResponse = $this->postJson(route('api-user_address.user_shipping_address.store'), $payload);
        $storeResponse->assertOk();
        $id = $storeResponse->json('data.id') ?? 1;
        $updatePayload = [
            'shipping_name' => 'Jane Doe',
            'shipping_address_line_1' => '456 New St',
            'shipping_state' => 'NewState',
            'shipping_city' => 'NewCity',
            'shipping_pin_code' => '654321',
            'shipping_country' => 'NewCountry',
            'shipping_phone' => '2223334444',
        ];
        $response = $this->putJson(route('api-user_address.user_shipping_address.update', $id), $updatePayload);
        $response->assertOk();
        $response->assertJsonFragment(['message' => 'Shipping address updated successfully.']);

        // Assert database has the updated record
        $this->assertDatabaseHas('user_shipping_addresses', [
            'id' => $id,
            'user_id' => $this->user->id,
            'shipping_name' => 'Jane Doe',
            'shipping_address_line_1' => '456 New St',
            'shipping_state' => 'NewState',
            'shipping_city' => 'NewCity',
            'shipping_pin_code' => 654321,
            'shipping_country' => 'NewCountry',
            'shipping_phone' => '2223334444',
        ]);
    }
}
