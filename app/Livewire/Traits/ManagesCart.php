<?php

namespace App\Livewire\Traits;

use App\Services\ShopActions;
use Livewire\Attributes\On;
use Flux\Flux;
use Illuminate\Support\Facades\Log;
use App\Models\OrderItem;

trait ManagesCart
{
    public $shopItems = [];
    public $productId;
    public $totalPrices = [];
    public $finalPrice;
    public $itemQtyList = [];
    public $shippingPrice;
    public $totalPrice;
    public function loadCartData(ShopActions $shopActions)
    {
        $shopItemsExist = $shopActions->showAllInCart(auth()->id());
        if ($shopItemsExist) {
            $this->shopItems = $shopItemsExist->keyBy('id')->toArray();
        }
        $this->totalPrices = [];
        $this->itemQtyList = [];
        foreach ($this->shopItems as $shopItem) {
            $pid = $shopItem['id'];
            $qty = $shopItem['pivot']['qty'];
            $this->itemQtyList[$pid] = $qty;
            $this->totalPrices[$shopItem['id']] = $shopItem['base_price'] * $qty;
        }
        $this->finalPrice = $shopActions->processFinalPrice($this->totalPrices);
        $this->shippingPrice = round(0.05 * $this->finalPrice, 2);
        $this->totalPrice = $this->finalPrice + $this->shippingPrice;
    }


    #[On('changes-to-cart')]
    public function refreshCartItems(ShopActions $shopActions)
    {
        $this->loadCartData($shopActions);
    }

    public function triggerRemoveAllQuantitiesFromCart(ShopActions $shopActions, int $productId, string $p_name)
    {
        $loggedUser = auth()->id();
        $shopActions->removeAllQuantitiesFromCart($loggedUser, $productId);
        $this->loadCartData($shopActions);
        Flux::toast('Removed ' . $p_name . ' from cart!');
        // $this->dispatch('changes-to-cart');
        // if you end up having to use a navbar cart later, uncomment this
        // with the time constraints, would you?
    }

    public function triggerChangeQtyInCart(ShopActions $shopActions, int $pid, int $newQty)
    {
        $loggedUser = auth()->id();
        $shopActions->changeQuantityInCart($loggedUser, $pid, $newQty);
        $this->loadCartData($shopActions);
        Flux::toast('Changed quantity to ' . $newQty . '.');
    }

    public function persistChanges(int $pid)
    {
        $newQty = $this->itemQtyList[$pid];
        $this->triggerChangeQtyInCart(app(ShopActions::class), $pid, $newQty);
    }
}
