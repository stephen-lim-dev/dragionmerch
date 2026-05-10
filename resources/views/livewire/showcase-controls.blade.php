<?php

use Livewire\Component;
use App\Services\ShopActions;
use Flux\Flux;

new class extends Component
{
    public $quantity = 1;
    public $product = [];
    public function triggerAddToCart(ShopActions $shopActions) {
        $loggedUser = auth()->id();
        $productId = $this->product['id'];
        $shopActions->addToCart($loggedUser, $productId, $this->quantity);
        Flux::toast('Added ' . $this->product['p_name'] . ' * ' . $this->quantity . ' to cart!');
    }

};
?>

{{-- The biggest battle is the war against ignorance. - Mustafa Kemal Atatürk --}}
<div class="bg-card border border-border rounded-xl p-6 grid grid-cols-3 gap-2">
    <h3 class="text-lg font-semibold text-text mb-4 col-span-3">Purchase Options</h3>

    {{-- Hint: You can put your quantity selector here --}}
    <div>
        <flux:label>Quantity:</flux:label>
        <flux:input wire:model="quantity" type="number" class="" value="1" min="1" max="{{ $product['stock'] }}"></flux:input>
    </div>
    <button type="button" class="px-3 py-1 bg-secondary text-secondary-fg rounded-xl h-2/3 self-end transition-all duration-200 ease-in-out hover:-translate-y-0.5 hover:shadow-lg hover:brightness-110 active:translate-y-0 active:scale-95 active:shadow-md focus:outline-none focus:ring-2 focus:ring-ring focus:ring-offset-2 focus:ring-offset-bg" @click="$dispatch('cart-modal-open')" x-data>
        View Cart
    </button>
    {{-- Hint: And your Add to Cart button right here --}}
    <button
        class="bg-primary text-primary-fg px-3 py-1 rounded-xl h-2/3 self-end transition-all duration-200 ease-in-out hover:-translate-y-0.5 hover:shadow-lg hover:brightness-110 active:translate-y-0 active:scale-95 active:shadow-md focus:outline-none focus:ring-2 focus:ring-ring focus:ring-offset-2 focus:ring-offset-bg"
        wire:click="triggerAddToCart"
        @click="$dispatch('changes-to-cart')"
        >
    Add to Cart</button>
</div>
