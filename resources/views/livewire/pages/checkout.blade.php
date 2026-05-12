<?php
use Livewire\Volt\Component;
use App\Services\ShopActions;
use App\Models\Order;
use Livewire\Attributes\On;
use Illuminate\Support\Facades\Log;
use Flux\Flux;

new class extends Component
{
    use \App\Livewire\Traits\ManagesCart;
    // Step 3: Create a method to adjust the quantity.
    // public function updateQuantity($itemId, $newQuantity) { ... }

    public function mount(ShopActions $shopActions) {
        $this->loadCartData($shopActions);
        if (empty($this->shopItems)) {
            session()->flash('toast_message', 'Your cart is empty, go find some items.');
            $this->redirect('/store', navigate: true);
        }
    }

    public function rendering() {
        if (empty($this->shopItems)) {
            Flux::toast('Your cart is empty, go find some items.');
            $this->redirect('/store', navigate: true);
        }
    }

};
?>
<div class="max-w-7xl mx-auto py-8 px-4 sm:px-6 lg:px-8 bg-bg min-h-screen text-text">
    <h1 class="text-3xl font-bold mb-8 text-primary">Your Checkout</h1>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        {{-- Left Column: Cart Items --}}
        <div class="lg:col-span-2 space-y-4">
            {{-- <!-- Step 4: Loop through your cart items using an @foreach loop --> --}}
            @foreach($shopItems as $item)
            <div class="bg-card border border-border rounded-xl p-4 flex flex-col sm:flex-row items-center gap-4 transition-all shadow-sm dark:bg-card dark:border-border">

                <!-- Product Image -->
                <div class="size-24 bg-card2 dark:bg-card2 rounded-md shrink-0 flex items-center justify-center overflow-hidden">
                    <span class="text-text-muted text-xs"><img src="{{ $item['image_url'] }}" alt=""></span>
                </div>

                <!-- Product Details -->
                <div class="flex-1 w-full">
                    <h3 class="text-lg font-semibold text-text dark:text-text">
                        {{ $item['p_name'] ?? 'Product Name Placeholder' }}
                    </h3>
                    <p class="text-sm text-text-muted dark:text-text-muted">
                        <!-- Output short description or category -->
                        {{ $item['p_description'] ?? 'Short description or category...' }}
                    </p>
                    <div class="text-primary dark:text-primary font-bold mt-2">
                        <!-- Output item price -->
                        &#8369;{{ $item['base_price'] ?? 0.00 }}
                    </div>
                </div>

                <!-- Actions: Adjust Quantity & Cancel -->
                <div class="flex items-center justify-between sm:justify-end w-full sm:w-auto gap-4 mt-4 sm:mt-0">
                    <!-- Step 5: Quantity Controls. Use wire:click to call your Livewire methods.
                        Why: This keeps the state in sync with the server without full page reloads. -->
                    <div x-data="{ localQty: @entangle('itemQtyList.' . $item['id'])}"
                        class="flex items-center gap-2 border border-border rounded-lg p-1 bg-card dark:bg-card"
                        >
                        <button class="px-2 py-1 text-text-muted hover:text-primary transition-colors"
                                @click="if(localQty > 1) localQty-- ">
                                -
                            </button>
                        <input class="w-8 text-center text-text font-medium" x-model="localQty" disabled>

                        <button class="px-2 py-1 text-text-muted hover:text-primary transition-colors"
                                @click="if({{ $item['stock'] }} > localQty) localQty++ ">
                                +
                            </button>
                    </div>

                    <!-- Step 6: Remove/Cancel Item Button.
                        Why: A user might change their mind. Providing an easy exit builds trust. -->
                    <button class="bg-secondary text-secondary-fg transition-colors p-2 rounded-md hover:bg-secondary/90 text-sm font-medium"
                            wire:click="persistChanges({{ $item['id'] }})">
                        Change Quantity
                    </button>
                    <button class="text-bad hover:text-bad-fg transition-colors p-2 rounded-md hover:bg-bad/10 text-sm font-medium"
                            wire:click="triggerRemoveAllQuantitiesFromCart( {{ $item['id'] }}, '{{ $item['p_name'] }}')">
                        Remove
                    </button>
                </div>
            </div>
            @endforeach
        </div>

        {{-- Right Column: Order Summary --}}
        <div class="bg-card border border-border rounded-xl p-6 h-fit shadow-sm dark:bg-card dark:border-border">
            <h2 class="text-xl font-bold text-text dark:text-text mb-4">Order Summary</h2>

            <div class="space-y-2 text-text-muted dark:text-text-muted border-b border-border pb-4 mb-4">
                <div class="flex justify-between">
                    <span>Subtotal</span>
                    <span>&#8369; {{ $finalPrice ?? '0.00' }}</span>
                </div>
                <div class="flex justify-between">
                    <ul class="list-disc pl-8">
                        @foreach ($shopItems as $key => $shopDisplayItem)
                            <li>&#8369;{{ $totalPrices[$key] }} - {{ $shopDisplayItem['p_name'] }} [{{ $shopDisplayItem['pivot']['qty'] }}]</li>
                        @endforeach
                    </ul>
                </div>
                <div class="flex justify-between">
                    <span>Shipping</span>
                    <span>&#8369; {{ $shippingPrice ?? '0.00' }}</span>
                </div>
            </div>

            <div class="flex justify-between text-lg font-bold text-text dark:text-text mb-6">
                <span>Total</span>
                <span class="text-primary dark:text-primary">&#8369; {{ $totalPrice ?? '0.00' }}</span>
            </div>

            <!-- Step 7: Proceed to Payment Button -->
            <!-- Why: The call-to-action should stand out clearly to guide the user towards conversion. -->
            <button class="w-full bg-primary hover:bg-ring text-card dark:text-card py-3 rounded-lg font-bold transition-colors"
                @click="$dispatch('payment-modal-open', { amount: {{ $totalPrice ?? 0 }}})">
                Confirm Order
            </button>
        </div>
    </div>
    <livewire:payment-input-processing-modal :totalAmount="$totalPrice ?? 0"/>
</div>
