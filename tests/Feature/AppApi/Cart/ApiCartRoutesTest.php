<?php

declare(strict_types=1);

namespace Tests\Feature\AppApi\Cart;

use App\Models\Cart\Cart;
use App\Models\Cart\CartItem;
use App\Models\Product\Product;
use App\Models\Product\ProductB2cPrice;
use App\Models\Product\ProductStock;
use App\Models\User;
use Database\Factories\UserShippingAddressFactory;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class ApiCartRoutesTest extends TestCase
{
    use RefreshDatabase;

    protected $seed = true;

    private User $user;

    private CartItem $cartItem;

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

    public function test_decrement_cart_item()
    {
        $payload = [
            'product_id' => 1,
            // Add other required fields as needed
        ];
        $response = $this->postJson(route('api-cart.decrement'), $payload);
        $response->assertStatus(200)->assertJsonStructure(['success', 'status', 'message']);
    }

    public function test_add_shipping_address_to_cart()
    {
        $user_shipping_address = UserShippingAddressFactory::new()->create([
            'user_id' => $this->user->id,
        ]);

        $payload = [
            'user_shipping_address_id' => $user_shipping_address->id,
        ];
        $response = $this->postJson(route('api-cart.add_shipping_address'), $payload);
        $response->assertStatus(200)->assertJsonStructure(['success', 'status', 'message']);
    }

    public function test_add_delivery_notes_to_cart()
    {
        $payload = [
            'delivery_notes' => 'Leave at the door',
        ];
        $response = $this->postJson(route('api-cart.add_delivery_notes'), $payload);
        $response->assertStatus(200)->assertJsonStructure(['success', 'status', 'message']);
    }

    public function test_cart_count()
    {
        $response = $this->getJson(route('api-cart.cartcount'));
        $response->assertStatus(200)->assertJsonStructure(['success', 'status', 'data' => ['count']]);
    }

    public function test_cart_index()
    {
        $response = $this->getJson(route('api-cart.cart.index'));
        $response->assertStatus(200)->assertJsonStructure(['success', 'status', 'data']);
    }

    public function test_cart_store()
    {
        $product = Product::factory()->withoutCallbacks()
                            ->has(ProductStock::factory(), 'productStock')
                            ->has(ProductB2cPrice::factory(), 'productB2cPrice')
                            ->create();

        $payload = [
            'product_id' => $product->id,
            'quantity' => 1,
            // Add other required fields as needed
        ];
        $response = $this->postJson(route('api-cart.cart.store'), $payload);
        $response->assertStatus(200)->assertJsonStructure(['success', 'status', 'message']);
    }

    public function test_cart_destroy()
    {
        $cartItemId = $this->cartItem->id;
        $response = $this->deleteJson(route('api-cart.cart.destroy', $cartItemId));
        $response->assertStatus(200)->assertJsonStructure(['success', 'status', 'message']);
    }
}
