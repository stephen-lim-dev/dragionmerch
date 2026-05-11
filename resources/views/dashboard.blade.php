<x-layouts::app :title="__('Storefront')">
    <div class="flex h-full w-full flex-1 flex-col gap-8 rounded-xl">

        <!-- Step 1: The Hero Section -->
        <!-- Why: A prominent visual hook. We use 'bg-card' to differentiate it from the main 'bg-bg'. -->
        <section class="flex flex-col items-center justify-center p-12 text-center rounded-2xl bg-card border border-border shadow-sm">
            <h1 class="text-4xl font-bold text-text mb-4">
                {{-- Add your catchy store headline here --}}
                Watch&#8599;This&#8600;Magic&#8599;Trick&#8600;
            </h1>
            <p class="text-lg text-text-muted mb-8 max-w-2xl">
                {{-- Add a subtitle or promotion description --}}
                &#8599;&#8592;To The Soul&#8595;&#8594;
            </p>

            <!-- Call to Action Button -->
            <!-- Note the use of 'bg-primary' and 'text-primary-fg' for high contrast and accessibility -->
            <a href="/store">
            <button class="px-6 py-3 rounded-lg font-semibold transition-all duration-200 bg-primary text-primary-fg hover:ring-2 hover:ring-ring hover:ring-offset-2">
                {{-- Button text (e.g., 'Shop Now') --}}
                SHOP HERE NOW
            </button>
            </a>
        </section>

        <!-- Step 2: The Product Grid -->
        <!-- Why: CSS Grid is perfect for responsive product layouts. Using 'auto-fit' means we don't need media queries to wrap columns. -->
        <section class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
            @foreach($items['details'] as $key => $productItem)
            {{-- Step 3: Iterate over your $products collection here using @foreach --}}
            <div>
                <a href="/products-{{ $productItem['id'] }}">
                    <livewire:product-card :product="$productItem" :thumb="$items['thumbs'][$key]"/>
                </a>
            </div>


            @endforeach
        </section>

    </div>
</x-layouts::app>
