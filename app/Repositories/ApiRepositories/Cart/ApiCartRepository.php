<?php

declare(strict_types=1);

namespace App\Repositories\ApiRepositories\Cart;

use App\Models\Cart\Cart;
use App\Models\Cart\CartItem;
use App\Models\Product\Product;

class ApiCartRepository
{
    public function getUserCart(int $userId): Cart
    {
        return Cart::createOrFirst(
            ['user_id' => $userId]
        );
    }

    public function getCartItem($cartId, $productId)
    {
        return CartItem::where('cart_id', $cartId)
            ->where('product_id', $productId)
            ->first();
    }

    public function updateCartItem(CartItem $cartItem, $cartItemArr)
    {
        return $cartItem->update($cartItemArr);
    }

    public function decrementCartItem(CartItem $cartItem, $decrementQty = 1)
    {
        return $cartItem->decrement('quantity', $decrementQty);
    }

    public function storeCartItem($cartItemArr)
    {
        return CartItem::create($cartItemArr);
    }

    public function getProductDetails(int $productId): ?Product
    {
        return Product::whereId($productId)
            ->select('id', 'shop_id')
            ->where('is_b2c_available', 1)
            ->active()
            ->with(['productB2cPrice' => function ($query) {
                $query->select('product_id', 'final_price');
            }])
            ->with(['productB2cOffer' => function ($query) {
                $query->select('product_id', 'discount_amount');
            }])
            ->with(['productStock' => function ($query) {
                $query->select('product_id', 'quantity');
            }])
            ->first();
    }

    public function getCartTotal(Cart $cart)
    {
        // return $cart->cartItems()
        //             ?->sum(\DB::raw('cart_items.price * cart_items.quantity'));

        $total = 0;

        foreach ($cart->cartItems as $item) {
            $total += $item->quantity * $item->product->productB2cPrice->final_price;
        }

        return $total;
    }

    public function deleteCartItem($cartItemId)
    {
        return CartItem::whereId($cartItemId)
            ->delete();
    }

    /* public function checkItemCart(int $userId, int $productId): int
    {
        $cart = $this->getUserCart($userId);
        $cartItem = CartItem::where('cart_id', $cart->id)
                                ->where('product_id', $productId)
                                ->first();
        if ($cartItem) {
            return $cartItem->quantity;
        }

        return 0;
    } */

    public function addUserAddressToCart(int $userId, int $userShippingAddressId)
    {
        return Cart::where('user_id', $userId)
            ->update([
                'user_shipping_address_id' => $userShippingAddressId,
            ]);
    }

    public function checkIfUserAddressInCart(int $userId, int $userShippingAddressId)
    {
        return Cart::where('user_id', $userId)
            ->where('user_shipping_address_id', $userShippingAddressId)
            ->exists();
    }

    public function clearUserAddressFromCart(int $userId)
    {
        return Cart::where('user_id', $userId)
            ->update([
                'user_shipping_address_id' => null,
            ]);
    }

    public function updateDeliveryNotesCart(int $userId, string $deliveryNotes)
    {
        return Cart::where('user_id', $userId)
            ->update([
                'delivery_notes' => $deliveryNotes,
            ]);
    }
}
