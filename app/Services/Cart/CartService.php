<?php

declare(strict_types=1);

namespace App\Services\Cart;

use App\DTO\Cart\CartItemDTO;
use App\Exceptions\CustomException;
use App\Models\User;
use App\Repositories\ApiRepositories\Cart\ApiCartRepository;
use App\Services\Product\ProductShippingCostService;

class CartService
{
    public function __construct(private ApiCartRepository $apiCartRepository)
    {
    }

    public function showCart(int $userId, bool $withShippingAmount = true): array|bool
    {
        $cart = $this->apiCartRepository->getUserCart($userId);

        $cartItems = $cart->cartItems;

        $total_discount_amount = 0;
        $total_amount = 0;
        $total_shipping_amount = 0;

        $total_base_amount = 0;
        $total_gst_amount = 0;

        $total_amount_with_gst_no_shipping_cost = 0;

        foreach ($cartItems as $cartItem) {
            $quantity = $cartItem->quantity;
            $product = $cartItem->loadMissing('product')->product;

            $discount_amount = $product->productB2cOffer?->discount_amount;
            $item_price = $product->productB2cPrice?->final_price;

            $cartItem->discount_amount = $discount_amount;
            $cartItem->price = $item_price;

            $cartItem->tax_percent = $product->tax_percent;

            $gstAmount = calculateReverseGstAmount((float) $item_price, (float) $product->tax_percent);
            $baseAmount = $item_price - $gstAmount;

            $cartItem->unit_base_price = $baseAmount;
            $cartItem->gst_amount = $gstAmount;

            $cartShippingAmount = 0;

            if ($withShippingAmount) {
                $shippingCostArr = (new ProductShippingCostService)->calcShippingAmount($cartItem->product);
                $cartShippingAmount = $shippingCostArr['shipping_amount'];
                $cartItem->shipping_amount = $cartShippingAmount;
                $cartItem->shipping_base_amount = $shippingCostArr['shipping_base_amount'];
                $cartItem->shipping_gst_amount = $shippingCostArr['shipping_gst_amount'];
                $total_shipping_amount += $cartItem->shipping_amount * $quantity;
            } else {
                $cartItem->shipping_amount = 0;
                $cartItem->shipping_base_amount = 0;
                $cartItem->shipping_gst_amount = 0;
            }

            $total_discount_amount += ($discount_amount * $quantity);

            $total_amount += (($item_price + $cartShippingAmount) * $quantity);

            $total_base_amount += (($cartItem->unit_base_price + $cartItem->shipping_base_amount) * $quantity);

            $total_gst_amount += (($gstAmount + $cartItem->shipping_gst_amount) * $quantity);

            $total_amount_with_gst_no_shipping_cost += ($item_price * $quantity);
        }

        // base_amount, discount_amount, gst_amount, total_amount
        return [
            'discount_code' => $cart->discount_code,
            'cartBaseAmount' => amount_number_format($total_base_amount),
            'cartDiscountAmount' => amount_number_format($total_discount_amount),
            'cartGstAmount' => amount_number_format($total_gst_amount),
            'cartSubTotal' => amount_number_format($total_amount_with_gst_no_shipping_cost),
            'cartShippingTotal' => amount_number_format($total_shipping_amount),
            'cartTotal' => amount_number_format($total_amount),
            'user_shipping_address_id' => $cart->user_shipping_address_id,
            'delivery_notes' => $cart->delivery_notes,
            'cartItems' => $cart->cartItems,
        ];
    }

    public function addCartItem(CartItemDTO $cartItemDto)
    {
        $cartItemArr = $cartItemDto->toArray();

        $product = $this->apiCartRepository->getProductDetails($cartItemArr['product_id']);

        if ($product) {
            $cartItemArr['shop_id'] = $product->shop_id;

            $quantityToAdd = $cartItemArr['quantity'];
            $productQtyAvl = $product->productStock->quantity;

            $cartItem = $this->apiCartRepository->getCartItem($cartItemArr['cart_id'], $cartItemArr['product_id']);

            if ($cartItem) {
                $newQty = $quantityToAdd + $cartItem->quantity;
                if ($newQty > $productQtyAvl) {
                    throw new CustomException(__('Cannot add more quantity.'));
                }
                // $qty = ($newQty > $productQtyAvl) ? $productQtyAvl : $newQty;
                $cartItemArr['quantity'] = $newQty;
                $this->apiCartRepository->updateCartItem($cartItem, $cartItemArr);
            } else {
                if ($quantityToAdd > $productQtyAvl) {
                    throw new CustomException(__('Quantity more than stock available. Please select less quantity.'));
                }
                // $qty = ($quantityToAdd > $productQtyAvl) ? $productQtyAvl : $quantityToAdd;
                $cartItemArr['quantity'] = $quantityToAdd;
                $this->apiCartRepository->storeCartItem($cartItemArr);
            }
        } else {
            throw new CustomException(__('Product not found.'));
        }
    }

    public function decrementCartItem(CartItemDTO $cartItemDto)
    {
        $cartItemArr = $cartItemDto->toArray();

        $quantityToReduce = $cartItemArr['quantity'];

        $cartItem = $this->apiCartRepository->getCartItem($cartItemArr['cart_id'], $cartItemArr['product_id']);

        if ($cartItem) {
            // Prevent decrement if quantity is 1
            if ($cartItem->quantity === 1) {
                return;
            }
            $newQty = $cartItem->quantity - $quantityToReduce;
            if ($newQty === 0) {
                $this->deleteCartItem($cartItem->id);
            }
            $this->apiCartRepository->decrementCartItem($cartItem);
        } else {
            throw new CustomException(__('Item does not exist in cart.'));
        }
    }

    public function deleteCartItem(int $cartItemId)
    {
        return $this->apiCartRepository->deleteCartItem($cartItemId);
    }

    public function checkItemCart(User $user, int $productId): bool
    {
        // return $userId ? $this->apiCartRepository->checkItemCart($userId, $productId) : 0;
        return $user->cartItems->contains('product_id', $productId);
    }
}
