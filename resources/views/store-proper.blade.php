<x-layouts::app>
    <!-- Step 1: Main Container Wrapper -->
    <div class="container mx-auto px-4 py-8 bg-bg text-text">

        <!-- Marketplace Header Section -->
        <livewire:marketplace-header-controls />

        <div class="flex flex-col md:flex-row gap-8">

            <!-- Step 3: Seller/Vendor Filter Sidebar -->
            <!-- Why: A buyer->seller model requires a way for buyers to easily find their favorite sellers -->
            <aside class="w-full md:w-64 shrink-0 bg-card rounded-xl p-6 border border-border h-fit">
                <h3 class="font-bold text-lg text-text mb-4">Top Sellers</h3>
                <div class="flex flex-col gap-3">

                    {{-- Step 3.1: Loop through your User/Seller models here --}}
                    <label class="flex items-center gap-3 text-text-muted hover:text-text cursor-pointer transition-colors">
                        <input type="checkbox" class="rounded border-border text-primary focus:ring-primary size-4">
                        <span class="text-sm">Storefront Alpha</span>
                    </label>
                    <label class="flex items-center gap-3 text-text-muted hover:text-text cursor-pointer transition-colors">
                        <input type="checkbox" class="rounded border-border text-primary focus:ring-primary size-4">
                        <span class="text-sm">Beta Merch</span>
                    </label>
                    <label class="flex items-center gap-3 text-text-muted hover:text-text cursor-pointer transition-colors">
                        <input type="checkbox" class="rounded border-border text-primary focus:ring-primary size-4">
                        <span class="text-sm">Gamma Goods</span>
                    </label>

                </div>
            </aside>

            <!-- Product Grid Area -->
            <div class="flex-1">
                <!-- Use CSS Grid to automatically handle responsive columns inside the flex container -->
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">

                    <!-- Step 4: Implement your Foreach loop here -->

                        <!-- Step 5: Render the Livewire component instead of raw HTML -->
                        <!-- Why: This keeps your storefront clean and reuses the Livewire component logic -->
                        {{-- <livewire:product-card :product="$product" :thumb="$product->getFirstMediaUrl()" /> --}}

                        @foreach($items['details'] as $key => $productItem)
                    {{-- Step 3: Iterate over your $products collection here using @foreach --}}
                    <div>
                        <a href="/products-{{ $productItem['id'] }}">
                            <livewire:product-card :product="$productItem" :thumb="$items['thumbs'][$key]" :showAddToCartToPage="true"/>
                        </a>
                    </div>


                    @endforeach


                </div>
            </div>
        </div>
    </div>
    @if(session('toast_message'))
        <div x-data x-init="Flux.toast('{{ session('toast_message') }}')"></div>
    @endif
</x-layouts::app>
