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
    protected $totalPrices = [];
    public $finalPrice;
    public $itemQtyList = [];
    public function loadCartData(ShopActions $shopActions)
    {
        $this->shopItems = $shopActions->showAllInCart(auth()->id())->keyBy('id')->toArray();
        $this->totalPrices = [];
        $this->itemQtyList = [];
        foreach ($this->shopItems as $shopItem) {
            $pid = $shopItem['id'];
            $qty = $shopItem['pivot']['qty'];
            $this->itemQtyList[$pid] = $qty;
            $this->totalPrices[] = $shopItem['base_price'] * $qty;
        }
        $this->finalPrice = $shopActions->processFinalPrice($this->totalPrices);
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

    public function qtyUp(int $pid)
    {
        if ($this->shopItems[$pid]['stock'] > $this->itemQtyList[$pid]) {
            $this->itemQtyList[$pid]++;
        }
    }

    public function qtyDown(int $pid)
    {
        if ($this->itemQtyList[$pid] > 1) {
            $this->itemQtyList[$pid]--;
        }
    }

    public function persistChanges(int $pid)
    {
        $newQty = $this->itemQtyList[$pid];
        $this->triggerChangeQtyInCart(app(ShopActions::class), $pid, $newQty);
    }
}
