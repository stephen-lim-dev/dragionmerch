<?php

use Livewire\Volt\Component;

new class extends Component
{
    // Step 1: Define any necessary public properties here if you are passing data directly
    // public $product;

    public $product = [];
    protected $image;
    protected $title;
    protected $description;
    protected $price;
    protected $actions;
};
?>

<div class="bg-card border border-border rounded-xl overflow-hidden flex flex-col transition-all hover:-translate-y-1 hover:shadow-lg dark:bg-card dark:border-border">
    {{-- Image Container --}}
    <div class="aspect-square bg-card dark:bg-card2 relative flex items-center justify-center">
        <!-- Step 2: Insert your product image here. -->
        {{-- <!-- You can use a Blade slot like {{ $image }} or an actual <img> tag if data is passed via properties --> --}}
        {{ $image ?? '<!-- Image Placeholder -->' }}
    </div>

    {{-- Details Container --}}
    <div class="p-4 flex flex-col flex-1 gap-2 text-text dark:text-text">

        {{-- Title Area --}}
        <div class="font-semibold text-lg">
            <!-- Step 3: Output the product name here -->
            {{ $title ?? 'Product Title Placeholder' }}
        </div>

        {{-- Description Area --}}
        <div class="text-sm text-text-muted dark:text-text-muted">
            <!-- Step 4: Output the category or short description -->
            {{ $description ?? 'Short description or category...' }}
        </div>

        {{-- Footer Area (Price & Actions) --}}
        <div class="mt-auto pt-4 flex items-center justify-between">
            <div class="font-bold text-xl text-primary dark:text-primary">
                <!-- Step 5: Output the formatted price -->
                {{ $price ?? '$0.00' }}
            </div>

            <div>
                <!-- Step 6: Add your Add to Cart button or Alpine.js logic here -->
                {{-- {{ $actions ?? '' }} --}}

            </div>
        </div>
    </div>
</div>
