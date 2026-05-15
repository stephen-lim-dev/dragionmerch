<x-layouts::app :title="__('Product Overview')">
    {{-- {{ dd($product) }} --}}
    <div class="container mx-auto px-4 py-8 bg-bg text-text">
        <!-- Main Product Layout Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">

            <!-- Left Column: Image & Controls -->
            <div class="flex flex-col gap-6">
                <!-- Step 1: Product Image -->
                <!-- We use an aspect ratio box here to ensure product images stay uniform -->
                <div class="aspect-square bg-card border border-border rounded-xl flex items-center justify-center overflow-hidden">
                    <img src="{{ $product['image_url'] ?? 'Image Placeholder' }}" alt="Product Image" class="object-cover w-full h-full">
                </div>

            </div>

            <!-- Right Column: Product Details -->
            <div class="flex flex-col gap-6 bg-card border border-border rounded-xl p-6 h-fit">
                                <!-- Step 2: Add to Cart Controls -->
                <!-- Grouping the purchase actions right beneath the visual element encourages conversion -->
                <livewire:showcase-controls :product="$product"/>
                <!-- Step 3: Product Title and Price -->
                <div class="border-b border-border pb-4">
                    <h1 class="text-3xl font-bold text-text mb-2">
                        {{ $product['p_name'] ?? 'Product Name' }}
                    </h1>
                    <p class="text-2xl font-bold text-primary">
                        &#8369; {{ $product['base_price'] ?? '0.00' }}
                    </p>
                </div>

                <!-- Step 4: Description -->
                <div class="text-text-muted">
                    <h2 class="text-xl font-semibold text-text mb-2">Description</h2>
                    <p class="leading-relaxed">
                        {{ $product['p_description'] ??
                    '
                    This is where the detailed product description goes.
                    It gives the buyer all the information they need before making a purchase.
                    '
                    }}
                    </p>
                </div>

                <!-- Step 5: Additional Details (e.g. Category, Seller) -->
                <div class="mt-4 pt-4 border-t border-border flex flex-col gap-2">
                    <div class="flex justify-between items-start sm:items-center gap-4">
                        <span class="text-text-muted mt-1 sm:mt-0 whitespace-nowrap">Categories:</span>
                        <div class="flex flex-wrap gap-2 justify-end">
                            @foreach($product['categories'] as $key => $productCategory)
                            <!-- Step: The "blob" design uses rounded-full for a pill shape, with your accent colors -->
                            <span class="px-3 py-1 bg-accent-ct text-accent-fg text-xs font-semibold rounded-full shadow-sm hover:opacity-90 transition-opacity cursor-default">
                                {{ $productCategory['c_name'] }}
                            </span>
                            @endforeach
                        </div>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-text-muted">Seller:</span>
                        <span class="font-semibold text-text">{{ $product['seller']['name'] }}</span>
                    </div>
                </div>
            </div>

        </div>
    </div>
    <livewire:view-cart-modal />

</x-layouts::app>

