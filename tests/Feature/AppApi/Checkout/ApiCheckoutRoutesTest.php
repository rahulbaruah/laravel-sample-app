<?php

declare(strict_types=1);

namespace Tests\Feature\AppApi\Checkout;

use App\Contracts\PaymentGateway\PaymentGatewayInterface;
use App\Enums\OrderStatusEnum;
use App\Enums\PaymentMethodEnum;
use App\Enums\PaymentModeEnum;
use App\Enums\PaymentStatusEnum;
use App\Models\Cart\Cart;
use App\Models\Cart\CartItem;
use App\Models\User;
use App\Services\Cart\CartService;
use Database\Factories\UserShippingAddressFactory;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Auth;
use Laravel\Sanctum\Sanctum;
use Mockery;
use Mockery\MockInterface;
use Tests\TestCase;

class ApiCheckoutRoutesTest extends TestCase
{
    use RefreshDatabase;

    protected $seed = true;

    protected User $user;

    protected Cart $cart;

    protected CartItem $cartItem;

    protected array $cartArr;

    protected CartService $cartService;

    protected function setUp(): void
    {
        parent::setUp();
        $this->user = User::factory()->create();
        Sanctum::actingAs($this->user);

        $userShippingAddress = UserShippingAddressFactory::new()->create([
            'user_id' => $this->user->id,
        ]);

        $this->cart = Cart::factory()->create([
            'user_id' => $this->user->id,
            'user_shipping_address_id' => $userShippingAddress->id,
        ]);
        $this->cartItem = CartItem::factory()->create([
            'cart_id' => Cart::first()->id,
        ]);

        $this->cartArr = app(CartService::class)->showCart($this->user->id);
    }

    public function tearDown(): void
    {
        Mockery::close();
        parent::tearDown();
    }

    public function test_checkout_confirm_route_returns_payment_url_for_payment_method_1()
    {
        $payload = [
            'payment_method' => PaymentMethodEnum::PaymentMethod1->value,
        ];

        $this->instance(
            PaymentGatewayInterface::class,
            Mockery::mock(PaymentGatewayInterface::class, function (MockInterface $mock) {
                $mock->shouldReceive('generatePaymentGatewayUrl')
                    ->once()
                    ->withAnyArgs()
                    ->andReturn('https://mocked-payment-url.test');
            })
        );

        $response = $this->postJson(route('api-checkout.checkout.confirm'), $payload);

        $response->assertStatus(200)
            ->assertJsonStructure([
                'success',
                'data' => [
                    'payment_url',
                ],
            ])
            ->assertJsonFragment([
                'payment_url' => 'https://mocked-payment-url.test',
            ]);

        $this->assertDatabaseHas('orders', [
            'user_id' => $this->user->id,
            'payment_status' => PaymentStatusEnum::Pending->value,
            'order_status' => OrderStatusEnum::Incomplete->value,
            'payment_mode' => PaymentModeEnum::Online->value,
            'currency' => 'INR',
            'base_amount' => $this->cartArr['cartBaseAmount'],
            'discount_amount' => $this->cartArr['cartDiscountAmount'],
            'gst_amount' => $this->cartArr['cartGstAmount'],
            'total_amount' => $this->cartArr['cartTotal'],
            'balance' => null,
            'shipping_amount' => $this->cartArr['cartShippingTotal'],
        ]);
    }

    public function test_checkout_confirm_route_fails_for_invalid_payment_method()
    {
        $payload = [
            'payment_method' => 'invalid_method',
        ];

        $response = $this->postJson(route('api-checkout.checkout.confirm'), $payload);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['payment_method']);
    }

    public function test_checkout_confirm_route_requires_authentication()
    {
        // Logout user
        Auth::guard('sanctum')->forgetUser();

        $payload = [
            'payment_method' => PaymentMethodEnum::PaymentMethod1->value,
        ];

        $response = $this->postJson(route('api-checkout.checkout.confirm'), $payload);

        $response->assertStatus(401);
    }

    public function test_checkout_response_route_returns_success_for_valid_payment_method_1_and_successful_gateway_response()
    {
        $payload = [
            'payment_method' => PaymentMethodEnum::PaymentMethod1->value,
            'encResp' => 'mocked-enc-resp',
        ];

        $this->instance(
            PaymentGatewayInterface::class,
            Mockery::mock(PaymentGatewayInterface::class, function (MockInterface $mock) {
                $mock->shouldReceive('processPaymentGatewayResponse')
                    ->once()
                    ->with('mocked-enc-resp')
                    ->andReturn('success');
            })
        );

        $response = $this->postJson(route('api-checkout.checkout.response'), $payload);

        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
                'data' => [
                    'order_status' => 'success',
                ],
            ]);
    }

    public function test_checkout_response_route_returns_failed_for_valid_payment_method_1_and_failed_gateway_response()
    {
        $payload = [
            'payment_method' => PaymentMethodEnum::PaymentMethod1->value,
            'encResp' => 'mocked-enc-resp',
        ];

        $this->instance(
            PaymentGatewayInterface::class,
            Mockery::mock(PaymentGatewayInterface::class, function (MockInterface $mock) {
                $mock->shouldReceive('processPaymentGatewayResponse')
                    ->once()
                    ->with('mocked-enc-resp')
                    ->andReturn('failed');
            })
        );

        $response = $this->postJson(route('api-checkout.checkout.response'), $payload);

        $response->assertStatus(500)
            ->assertJson([
                'success' => false,
                'data' => [
                    'order_status' => 'failed',
                ],
            ]);
    }

    public function test_checkout_response_route_fails_for_invalid_payment_method()
    {
        $payload = [
            'payment_method' => 'invalid_method',
            'encResp' => 'mocked-enc-resp',
        ];

        $response = $this->postJson(route('api-checkout.checkout.response'), $payload);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['payment_method']);
    }

    public function test_checkout_response_route_requires_enc_resp_for_payment_method_1()
    {
        $payload = [
            'payment_method' => PaymentMethodEnum::PaymentMethod1->value,
            // 'encResp' is missing
        ];

        $response = $this->postJson(route('api-checkout.checkout.response'), $payload);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['encResp']);
    }

    public function test_checkout_response_route_requires_authentication()
    {
        Auth::guard('sanctum')->forgetUser();

        $payload = [
            'payment_method' => PaymentMethodEnum::PaymentMethod1->value,
            'encResp' => 'mocked-enc-resp',
        ];

        $response = $this->postJson(route('api-checkout.checkout.response'), $payload);

        $response->assertStatus(401);
    }

    public function test_checkout_index_route_returns_cart_and_shipping_addresses_for_authenticated_user()
    {
        $response = $this->getJson(route('api-checkout.checkout.index'));

        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
            ])
            ->assertJsonStructure([
                'success',
                'data' => [
                    'cart' => [
                        'cartBaseAmount',
                        'cartDiscountAmount',
                        'cartGstAmount',
                        'cartSubTotal',
                        'cartShippingTotal',
                        'cartTotal',
                        'delivery_notes',
                    ],
                    'user_shipping_addresses',
                    'selected_user_shipping_address',
                ],
            ]);
    }

    public function test_checkout_index_route_returns_cart_empty_message_when_cart_is_empty()
    {
        // Remove all cart items for the user
        CartItem::query()->delete();
        Cart::query()->delete();

        $response = $this->getJson(route('api-checkout.checkout.index'));

        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
                'message' => __('Cart empty.'),
            ]);
    }

    public function test_checkout_index_route_requires_authentication()
    {
        Auth::guard('sanctum')->forgetUser();

        $response = $this->getJson(route('api-checkout.checkout.index'));

        $response->assertStatus(401);
    }
}
