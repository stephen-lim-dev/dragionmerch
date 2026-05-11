<?php
use Flux\Flux;
use Livewire\Volt\Component;
use App\Services\ShopActions;
use Illuminate\Support\Facades\Log;

new class extends Component
{
    // Step 1: Define any necessary public properties here if you are passing data directly
    // public $product;

    public $product = [];
    public $thumb;
    protected $image;
    public $showAddToCartToPage = false;

    public function triggerAddToCart(ShopActions $shopActions) {
        $loggedUser = auth()->id();
        $productId = $this->product['id'];
        $shopActions->addToCart($loggedUser, $productId, 1);
        Flux::toast('Added ' . $this->product['p_name']. ' to cart!');
    }
};
?>
{{-- @php
Log::debug($product['p_name']);
@endphp --}}
<div class="bg-card border border-border rounded-xl overflow-hidden flex flex-col transition-all hover:-translate-y-1 hover:shadow-lg dark:bg-card dark:border-border">
    {{-- Image Container --}}
    <div class="aspect-square bg-card dark:bg-card2 relative flex items-center justify-center">
        <!-- Step 2: Insert your product image here. -->
        {{-- <!-- You can use a Blade slot like {{ $image }} or an actual <img> tag if data is passed via properties --> --}}
        <img src="{{ $thumb }}" alt="">
    </div>

    {{-- Details Container --}}
    <div class="p-4 flex flex-col flex-1 gap-2 text-text dark:text-text">

        {{-- Title Area --}}
        <div class="font-semibold text-lg">
            <!-- Step 3: Output the product name here -->
            {{ $product['p_name'] ?? 'Product Title Placeholder' }}
        </div>

        {{-- Description Area --}}
        <div class="text-sm text-text-muted dark:text-text-muted">
            <!-- Step 4: Output the category or short description -->
            {{ $product['p_description'] ?? 'Short description or category...' }}
        </div>

        {{-- Seller Info Area (Marketplace Model) --}}
        <div class="flex items-center gap-2 mt-2">
            <!-- Step 4.5: Output the seller's avatar and name here.
                 Why: In a multi-seller model, buyers need to know who they are buying from. -->
            <div class="size-6 rounded-full bg-accent-ct text-accent-fg flex items-center justify-center text-xs font-bold">
                {{ collect(explode(' ', $product['seller']['name'] ?? "Seller Seele"))->map(fn($word) => strtoupper($word[0]))->join('')}}
            </div>
            <a href="#" class="text-xs text-text-muted hover:text-primary transition-colors cursor-pointer">
                {{ $product['seller']['name'] ?? "Seller Seele"}}
            </a>
        </div>

        {{-- Footer Area (Price & Actions) --}}
        <div class="mt-auto pt-4 flex items-center justify-between">
            <div class="font-bold text-xl text-primary dark:text-primary">
                <!-- Step 5: Output the formatted price -->
                &#8369; {{ $product['base_price'] ?? '$0.00' }}
            </div>

            <div>
                <!-- Step 6: Add your Add to Cart button or Alpine.js logic here -->
                {{-- {{ $actions ?? '' }} --}}
                @if($showAddToCartToPage)
                <button
                    class="bg-primary text-text px-3 py-1 rounded"
                    wire:click="triggerAddToCart"
                    @click="$dispatch('changes-to-cart')"
                    >
                    Add to Cart</button>
                @endif
            </div>
        </div>
    </div>
</div>
