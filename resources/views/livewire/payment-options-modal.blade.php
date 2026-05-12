<?php

use Livewire\Component;

new class extends Component
{
    // Step 1: Define properties for the selected payment method (e.g., public string $paymentMethod = 'credit_card';)
    
    // Step 2: Create a method to handle the payment confirmation that will be called from the modal.
    public function confirmPayment()
    {
        // Add your validation or checkout logic here
        // Consider using Form Requests if abstracting this to a controller later, 
        // but for Livewire, $this->validate() works great!
    }
};
?>

<div>
    {{-- Step 3: Wrap this inside your modal component (e.g., a Flux modal or an Alpine.js x-dialog) --}}
    <!-- We're using bg-card and text-text defined in app.css for the modal base -->
    <div class="p-6 bg-card text-text rounded-lg shadow-lg max-w-md mx-auto dark:bg-card dark:text-text">
        <h2 class="text-xl font-bold mb-4">Select Payment Method</h2>
        
        {{-- Step 4: Create selectable cards for Payment Options --}}
        <div class="space-y-4">
            <!-- Example Option -->
            <label class="flex items-center space-x-3 p-3 border border-border rounded cursor-pointer hover:bg-card2 transition">
                <input type="radio" wire:model="paymentMethod" value="credit_card" class="text-primary focus:ring-ring">
                <span>Credit Card</span>
            </label>
            
            <!-- Your turn: Create the other payment options (e.g., PayPal, Bank Transfer) using similar utility classes! -->
        </div>

        {{-- Step 5: Add Action Buttons --}}
        <div class="mt-6 flex justify-end space-x-3">
            <!-- Cancel Button -->
            <button class="px-4 py-2 text-text-muted hover:text-text transition">Cancel</button>
            
            <!-- Confirm Button -->
            <!-- Use bg-primary and text-primary-fg for the main call to action -->
            <button wire:click="confirmPayment" class="px-4 py-2 bg-primary text-primary-fg rounded hover:opacity-90 transition">
                Confirm
            </button>
        </div>
    </div>
</div>