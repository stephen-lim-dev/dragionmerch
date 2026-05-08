<x-layouts::app>
    <!-- Step 1: Main Container Wrapper -->
    <div class="container mx-auto px-4 py-8 bg-bg text-text">
        
        <!-- Marketplace Header Section -->
        <div class="mb-8 flex flex-col sm:flex-row sm:items-center justify-between border-b border-border pb-4 gap-4">
            <div>
                <!-- Using 'text-primary' to make the heading pop with our brand color -->
                <h1 class="text-3xl font-bold text-primary">Marketplace</h1>
                <p class="text-text-muted mt-2">Discover products from verified independent sellers.</p>
            </div>
            
            <!-- Step 2: Call to Action for Sellers -->
            <!-- Using accent colors for secondary actions to avoid clashing with primary brand -->
            <a href="#" class="px-4 py-2 bg-accent-ct text-accent-fg rounded-lg font-semibold hover:opacity-90 transition-opacity text-center">
                Become a Seller
            </a>
        </div>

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
                    {{-- @foreach($products as $product) --}}

                        <!-- Step 5: Render the Livewire component instead of raw HTML -->
                        <!-- Why: This keeps your storefront clean and reuses the Livewire component logic -->
                        {{-- <livewire:product-card :product="$product" :thumb="$product->getFirstMediaUrl()" /> --}}
                        
                        <!-- Temporary Placeholder for visual testing (Delete when implementing foreach) -->
                        <livewire:product-card />
                        <livewire:product-card />
                        <livewire:product-card />

                    {{-- @endforeach --}}

                </div>
            </div>
        </div>
    </div>
</x-layouts::app>
