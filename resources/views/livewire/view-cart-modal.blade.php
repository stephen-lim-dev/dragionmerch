<?php

use Livewire\Component;
use App\Models\OrderItem;
use App\Services\ShopActions;
use Livewire\Attributes\On;
use Flux\Flux;
use Illuminate\Support\Facades\Log;

new class extends Component
{
    public $shopItems = [];
    public $productId;
    protected $totalPrices = [];
    public function mount(ShopActions $shopActions) {
        $this->shopItems = $shopActions->showAllInCart(auth()->id());
    }

    #[On('changes-to-cart')]
    public function refreshCartItems(ShopActions $shopActions) {
        $this->shopItems = $shopActions->showAllInCart(auth()->id());
        $this->processFinalPrice($this->totalPrices);
    }

    public function triggerRemoveAllQuantitiesFromCart(ShopActions $shopActions, int $productId, string $p_name) {
        $loggedUser = auth()->id();
        $shopActions->removeAllQuantitiesFromCart($loggedUser, $productId);
        Flux::toast('Removed ' . $p_name . ' from cart!');
    }

    protected function processFinalPrice(array $partialPriceList) {
        $finalPrice = 0;
        foreach ($partialPriceList as $partialPrice) {
            $finalPrice += $partialPrice;
            // Log::info($finalPrice);
        }
        return $finalPrice;
    }
};
?>

<div>
    {{-- Modal Overlay --}}
    <div
        class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 backdrop-blur-sm"
        x-data="{ open: false }"
        @cart-modal-open.window="open = true"
        @cart-modal-close="open = false"
        x-show="open"
        x-cloak>

        {{-- Modal Container --}}
        <div class="bg-bg text-(--color-text) w-full max-w-2xl max-h-[90vh] rounded-xl shadow-2xl flex flex-col overflow-hidden border border-[var(--color-border)]">

            {{-- Header --}}
            <div class="p-4 border-b border-border flex justify-between items-center bg-(--color-card)">
                <h2 class="text-xl font-bold font-sans text-primary">Your Cart</h2>
                {{-- Step 1: Use wire:click to trigger the Livewire method that closes the modal. --}}
                <button class="text-text-muted hover:text-bad transition-colors" @click="$dispatch('cart-modal-close')">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
            </div>

            {{-- Scrollable Cart Items Area --}}
            <div class="flex-1 overflow-y-auto p-4 space-y-4">
                {{-- Step 2: Write a @foreach loop here to iterate over your cart items. --}}
                @foreach($shopItems as $key => $showItems)
                @php
                    $this->totalPrices[] = $showItems['base_price'] * $showItems['pivot']['qty'];
                @endphp
                {{-- Example Item Scaffold (Integrate this with your loop) --}}
                <div class="flex items-center gap-4 p-4 bg-(--color-card2) rounded-lg shadow-sm border border-border">
                    {{-- Step 3: Display item image --}}
                    <div class="w-20 h-20 bg-border rounded-md shrink-0 overflow-hidden">
                        <img src="{{ $showItems['image_url'] }}" class="object-cover object-center w-full h-full">
                    </div>

                    <div class="flex-1">
                        {{-- Step 4: Display item name and price --}}
                        <h3 class="font-bold text-(--color-text)">{{ $showItems['p_name'] ?? 'Item Name Placeholder' }}</h3>
                        <p class="text-text-muted">&#8369;{{ $showItems['base_price'] ?? '0.00' }} * {{ $showItems['pivot']['qty'] ?? 0 }}</p>
                    </div>
                    {{-- Step 5: Add a remove or quantity update button --}}
                    <button class="px-3 py-1 bg-bad text-bad-fg rounded hover:opacity-90 transition-opacity"
                        wire:click="triggerRemoveAllQuantitiesFromCart({{ $showItems['id'] }}, '{{ $showItems['p_name'] }}')"
                        @click="$dispatch('changes-to-cart')">
                        Remove
                    </button>
                </div>
                @endforeach
                {{-- End of @foreach loop --}}
            </div>
            {{-- Footer Area with Actions --}}
            <div class="p-4 border-t border-border bg-(--color-card) flex justify-between items-center">
                {{-- Step 6: Add your logic to the Back button to return to shopping --}}
                <button class="px-4 py-2 border border-border rounded-md text-text-muted hover:bg-bg transition-colors">
                    Back to Shopping
                </button>

                <div class="flex items-center gap-4">
                    {{-- Step 7: Display total price here --}}
                    <span class="font-bold text-lg">Total: &#8369;{{ $this->processFinalPrice($this->totalPrices) }}</span>

                    {{-- Step 8: Add Checkout button with Livewire click handler --}}
                    <button class="px-6 py-2 bg-primary text-primary-fg font-bold rounded-md hover:opacity-90 shadow-md transition-all">
                        Proceed to Checkout
                    </button>
                </div>
            </div>

        </div>
    </div>
</div>
