<?php

use Livewire\Component;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Reactive;
use App\Models\Order;
use Flux\Flux;

new class extends Component
{
    // Step 1: Define the state
    #[Reactive]
    public float $totalAmount = 0.0; // Example total amount due
    public ?float $amountPaid = null;   // The amount entered by the user

    // Step 2: Calculate the change dynamically using a Computed property
    #[Computed]
    public function change()
    {
        // Your turn! Add the logic to calculate the change.
        // Hint: What happens if $this->amountPaid is less than $this->totalAmount or null?
        // You'll want to handle that to avoid showing negative change.
        return
            ($this->totalAmount >= $this->amountPaid) ? 0 : $this->amountPaid - $this->totalAmount
        ; // Replace this with the actual calculation!

    }
    public function checkOutData() {
        $ordersModel = Order::where('uid', auth()->id())->where('status', 'CART')->firstOrFail();
        if ($this->amountPaid < $this->totalAmount) {
            Flux::toast('Please pay a suitable amount to continue.');
            return;
        }
        $ordersModel->updateOrFail(
            [
                'status' => 'PROCESSING',
                'total_item_amount' => $this->totalAmount,
                'payment_amount' => $this->amountPaid,
                'change' => $this->change()
            ]
        );
        session()->flash('toast_message', 'Items successfully bought! Be sure to turn on notifications!');
        $this->redirect('/store', navigate:true);
    }
};
?>

<div>
    <div
    class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 backdrop-blur-sm"
    x-data="{ open: false }"
    @payment-modal-open.window="open = true;"
    @payment-modal-close="open = false"
    x-show="open"
    x-cloak>
        <!-- Step 3: Scaffold the UI using your custom app.css color variables -->
        <div class="p-6 bg-card text-text rounded-lg shadow-md max-w-sm mx-auto border border-border">

            <div class="flex justify-between">
            <h2 class="text-xl font-bold mb-4 border-b border-border pb-2">Payment Processing</h2>
            <button class="text-text-muted hover:text-bad transition-colors mb-4 pb-2" @click="$dispatch('payment-modal-close')">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
            </button>
            </div>
            <!-- Order Summary -->
            <div class="mb-4 flex justify-between items-center text-lg">
                <span>Total Due:</span>
                <!-- Using the warn color for emphasis on what needs to be paid -->
                <span class="font-bold text-warn">₱{{ number_format($totalAmount, 2) }}</span>
            </div>

            <!-- Payment Input -->
            <div class="mb-4">
                <label class="block text-sm font-medium mb-1">Amount Paid</label>
                <!--
                Step 4: Use wire:model.live so Livewire sends a request to the server
                and updates the calculated change INSTANTLY as the user types!
                -->
                <input type="number"
                    wire:model.live.debounce.1000ms="amountPaid"
                    class="w-full p-3 border border-border rounded bg-card2 text-text focus:outline-none focus:ring-2 focus:ring-ring"
                    placeholder="Enter amount...">
            </div>

            <!-- Change Display -->
            <div class="mt-4 p-4 rounded bg-card2 flex justify-between items-center">
                <span class="text-lg">Change:</span>
                <!--
                Step 5: Display the computed change.
                Bonus: Try dynamically changing this class to 'text-bad' if they haven't paid enough yet!
                -->
                <span class="text-2xl font-bold text-good">
                    ₱{{ number_format($this->change, 2) }}
                </span>
            </div>
            <!--
                Step 6: The Checkout Action.
                Using `block w-full text-center` to make the anchor tag behave like a full-width button.
                We pull `bg-primary` and `text-primary-fg` from app.css for the brand colors!
            -->
            <a wire:click="checkOutData" class="block w-full text-center mt-6 py-3 bg-primary text-primary-fg font-bold text-lg rounded-lg shadow-md hover:opacity-90 hover:shadow-lg transition-all cursor-pointer">
                Check Out!
            </a>
        </div>
    </div>
</div>
