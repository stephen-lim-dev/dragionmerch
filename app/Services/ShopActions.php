<?php

namespace App\Services;

use App\Models\Address;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;

class ShopActions
{
    /**
     * Create a new class instance.
     */
    public function __construct()
    {
        //
    }

    public function addToCart(int $uid, int $pid, int $qty)
    {
        $productModel = Product::select('pid', 'base_price')->findOrFail($pid);
        $userAddress = Address::where('uid', $uid);
        $orderModel = Order::firstOrCreate(
            ['uid' => $uid, 'status' => 'CART'],
            [
                'uid' => $uid,
                'status' => 'CART',
                'order_date' => now(),
                'shipping_address' => $userAddress->value('address') . ' ' . $userAddress->value('zip_code')
            ]
        );
        $existingProductOrder = $orderModel->products()->find($pid);

        if ($existingProductOrder) {
            $currentQty = $existingProductOrder->pivot->qty;
            $newQty = $currentQty + $qty;

            $orderModel->products()->updateExistingPivot($pid, [
                'qty' => $newQty
            ]);
        } else {
            $orderModel->products()->attachOrFail($pid, [
                'qty' => $qty,
                'price_at_purchase' => $productModel->base_price
            ]);
        }
        return true;
    }

    public function showAllInCart(int $uid)
    {
        $orderModel = Order::where('uid', $uid)->where('status', 'CART')->first();
        $orderItems = [];
        if (!$orderModel) {
            return [];
        }
        $orderItems = $orderModel->products()->get();
        $orderItems->each(function ($item) {
            $item->image_url = $item->getFirstMediaUrl();
        });
        return $orderItems;
    }

    public function removeAllQuantitiesFromCart(int $uid, int $pid)
    {
        $orderModel = Order::where('uid', $uid)->where('status', 'CART')->first();
        if (!$orderModel) {
            return false;
        }
        $orderModel->products()->detach($pid);
        return true;
    }

    public function changeQuantityInCart(int $uid, int $productId, int $newQty)
    {
        $orderModel = Order::where('uid', $uid)->where('status', 'CART')->first();
        if (!$orderModel) {
            return false;
        }

        $orderModel->products()->updateExistingPivot($productId, [
            'qty' => $newQty
        ]);
    }

    public function processFinalPrice(array $partialPriceList)
    {
        $finalPrice = 0;
        foreach ($partialPriceList as $partialPrice) {
            $finalPrice += $partialPrice;
            // Log::info($finalPrice);
        }
        return $finalPrice;
    }
}
