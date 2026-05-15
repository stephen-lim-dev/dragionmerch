<?php

use Livewire\Component;

new class extends Component
{
    //
};
?>

<div>
    {{-- Because you are alive, everything is possible. - Thich Nhat Hanh --}}
    <div class="mb-8 flex flex-col sm:flex-row sm:items-center justify-between border-b border-border pb-4 gap-4">
        <div>
            <!-- Using 'text-primary' to make the heading pop with our brand color -->
            <h1 class="text-3xl font-bold text-primary">Marketplace</h1>
            <p class="text-text-muted mt-2">Discover products from verified independent sellers.</p>
        </div>

        <a href="/checkout" wire:navigate class="ml-auto px-4 py-2 bg-primary text-primary-fg rounded-lg font-semibold hover:opacity-90 transition-opacity text-center">
            Go To Checkout
        </a>

        <button @click="$dispatch('cart-modal-open')" x-data class=" px-4 py-2 bg-secondary text-secondary-fg rounded-lg font-semibold hover:opacity-90 transition-opacity text-center">
            View Your Cart
        </button>

        <!-- Step 2: Call to Action for Sellers -->
        <!-- Using accent colors for secondary actions to avoid clashing with primary brand -->
        @hasrole('seller')
            <!-- Alternate Button for Existing Sellers -->
            <a href="/seller/product-listings" class="px-4 py-2 bg-accent-ct text-accent-fg rounded-lg font-semibold hover:opacity-90 transition-opacity text-center">
                My Product Listings
            </a>
        @else
            <!-- Default Button for Buyers -->
            <a href="/seller/form" class="px-4 py-2 bg-accent-ct text-accent-fg rounded-lg font-semibold hover:opacity-90 transition-opacity text-center">
                Become a Seller
            </a>
        @endhasrole
    </div>
    <livewire:view-cart-modal />
</div>
