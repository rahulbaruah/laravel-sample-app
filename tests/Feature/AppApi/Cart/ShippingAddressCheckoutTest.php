<?php

declare(strict_types=1);

namespace Tests\Feature\AppApi\Cart;

use App\Models\Cart\Cart;
use App\Models\Cart\CartItem;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class ShippingAddressCheckoutTest extends TestCase
{
    use RefreshDatabase;

    protected $seed = true;

    protected User $user;

    protected CartItem $cartItem;

    protected function setUp(): void
    {
        parent::setUp();
        $this->user = User::factory()->create();
        Sanctum::actingAs($this->user);

        Cart::factory()->create([
            'user_id' => $this->user->id,
        ]);

        $this->cartItem = CartItem::factory()->create([
            'cart_id' => Cart::first()->id,
        ]);
    }

    public function test_shipping_address_checkout_store()
    {
        $payload = [
            'shipping_name' => 'John Doe',
            'shipping_address_line_1' => '123 Main St',
            'shipping_address_line_2' => 'Apt 4B',
            'shipping_landmark' => 'Near Park',
            'shipping_phone' => '1234567890',
            'shipping_phone_alt' => '0987654321',
            'shipping_state' => 'State',
            'shipping_city' => 'City',
            'shipping_pin_code' => 123456,
            'shipping_country' => 'Country',
            'ship_bill_diff' => false,
            'company_name' => 'Acme Inc.',
            'gst_no' => 'GST123456',
            'default' => true,
        ];

        $response = $this->postJson(route('api-user_address.shipping_address_checkout.store'), $payload);

        $response->assertStatus(200)
            ->assertJson([
                'message' => 'Shipping address added successfully.',
            ]);

        // Assert database has the created record
        $this->assertDatabaseHas('user_shipping_addresses', [
            'user_id' => $this->user->id,
            'shipping_name' => $payload['shipping_name'],
            'shipping_address_line_1' => $payload['shipping_address_line_1'],
            'shipping_address_line_2' => $payload['shipping_address_line_2'],
            'shipping_landmark' => $payload['shipping_landmark'],
            'shipping_phone' => $payload['shipping_phone'],
            'shipping_phone_alt' => $payload['shipping_phone_alt'],
            'shipping_state' => $payload['shipping_state'],
            'shipping_city' => $payload['shipping_city'],
            'shipping_pin_code' => $payload['shipping_pin_code'],
            'shipping_country' => $payload['shipping_country'],
            'ship_bill_diff' => $payload['ship_bill_diff'],
            'company_name' => $payload['company_name'],
            'gst_no' => $payload['gst_no'],
            'default' => $payload['default'],
        ]);
    }

    public function test_shipping_address_checkout_update()
    {
        // First, create a shipping address
        $payload = [
            'shipping_name' => 'John Doe',
            'shipping_address_line_1' => '123 Main St',
            'shipping_address_line_2' => 'Apt 4B',
            'shipping_landmark' => 'Near Park',
            'shipping_phone' => '1234567890',
            'shipping_phone_alt' => '0987654321',
            'shipping_state' => 'State',
            'shipping_city' => 'City',
            'shipping_pin_code' => 123456,
            'shipping_country' => 'Country',
            'ship_bill_diff' => false,
            'company_name' => 'Acme Inc.',
            'gst_no' => 'GST123456',
            'default' => true,
        ];

        $storeResponse = $this->postJson(route('api-user_address.shipping_address_checkout.store'), $payload);
        $storeResponse->assertStatus(200);

        // Assert database has the created record
        $this->assertDatabaseHas('user_shipping_addresses', [
            'user_id' => $this->user->id,
            'shipping_name' => $payload['shipping_name'],
        ]);

        // Get the created address ID
        $cart = Cart::where('user_id', $this->user->id)->first();
        $addressId = $cart->user_shipping_address_id;

        // $updatePayload = $payload;
        $updatePayload = [
            'shipping_name' => 'Jane Smith',
            'shipping_address_line_1' => '456 Elm St',
            'shipping_address_line_2' => 'Suite 5C',
            'shipping_landmark' => 'Opposite Mall',
            'shipping_phone' => '1122334455',
            'shipping_phone_alt' => '5544332211',
            'shipping_state' => 'New State',
            'shipping_city' => 'New City',
            'shipping_pin_code' => 654321,
            'shipping_country' => 'New Country',
            'ship_bill_diff' => true,
            'billing_name' => 'Jane Doe',
            'billing_address_line_1' => '456 Other St',
            'billing_address_line_2' => 'Suite 5',
            'billing_phone' => '1112223333',
            'billing_state' => 'OtherState',
            'billing_city' => 'OtherCity',
            'billing_pin_code' => '654321',
            'billing_country' => 'OtherCountry',
            'company_name' => 'Beta LLC',
            'gst_no' => 'GST654321',
            'default' => false,
        ];

        $response = $this->putJson(route('api-user_address.shipping_address_checkout.update', $addressId), $updatePayload);

        $response->assertStatus(200)
            ->assertJson([
                'message' => 'Shipping address added successfully.',
            ]);

        // Assert database has updated record
        $this->assertDatabaseHas('user_shipping_addresses', [
            'id' => $addressId,
            'shipping_name' => $updatePayload['shipping_name'],
            'shipping_address_line_1' => $updatePayload['shipping_address_line_1'],
            'shipping_address_line_2' => $updatePayload['shipping_address_line_2'],
            'shipping_landmark' => $updatePayload['shipping_landmark'],
            'shipping_phone' => $updatePayload['shipping_phone'],
            'shipping_phone_alt' => $updatePayload['shipping_phone_alt'],
            'shipping_state' => $updatePayload['shipping_state'],
            'shipping_city' => $updatePayload['shipping_city'],
            'shipping_pin_code' => $updatePayload['shipping_pin_code'],
            'shipping_country' => $updatePayload['shipping_country'],
            'ship_bill_diff' => $updatePayload['ship_bill_diff'],
            'billing_name' => $updatePayload['billing_name'],
            'billing_address_line_1' => $updatePayload['billing_address_line_1'],
            'billing_address_line_2' => $updatePayload['billing_address_line_2'],
            'billing_phone' => $updatePayload['billing_phone'],
            'billing_state' => $updatePayload['billing_state'],
            'billing_city' => $updatePayload['billing_city'],
            'billing_pin_code' => $updatePayload['billing_pin_code'],
            'billing_country' => $updatePayload['billing_country'],
            'company_name' => $updatePayload['company_name'],
            'gst_no' => $updatePayload['gst_no'],
            'default' => $updatePayload['default'],
        ]);
    }
}
