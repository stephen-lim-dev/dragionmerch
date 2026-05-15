<?php
use Livewire\Component;
use App\Models\Product;
use App\Models\Category;
use Livewire\Attributes\Computed;

new class extends Component
{
    // This array will hold the IDs of the checkboxes the user clicks!
    public $selectedCategories = [];

    // Fetch the categories for the sidebar
    #[Computed]
    public function categories() {
        return Category::all();
    }

    // Fetch the products for the grid
    #[Computed]
    public function products() {
        $query = Product::query();

        // If the user has checked any boxes, filter the query!
        if (!empty($this->selectedCategories)) {
            // "whereHas" is Eloquent's magic method for filtering by relationships!
            $query->whereHas('categories', function($q) {
                $q->whereIn('categories.id', $this->selectedCategories);
            });
        }

        return $query->get();
    }
};
?>

<div class="flex flex-col md:flex-row gap-8">
    {{-- Smile, breathe, and go slowly. - Thich Nhat Hanh --}}
    <aside class="w-full md:w-64 shrink-0 bg-card rounded-xl p-6 border border-border h-fit">
        <!-- Step 3.2: Categories Filter -->
        <h3 class="font-bold text-lg text-text mb-4">Categories</h3>
        <div class="flex flex-col gap-3">
            @foreach($this->categories as $category)


            <label class="flex items-center gap-3 text-text-muted hover:text-text cursor-pointer transition-colors">
                <input type="checkbox" wire:model.live="selectedCategories" value="{{ $category->id }}" class="rounded border-border text-primary focus:ring-primary size-4">
                <span class="text-sm">{{ $category->c_name }}</span>
            </label>

            @endforeach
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

                @foreach($this->products as $productItem)
            {{-- Step 3: Iterate over your $products collection here using @foreach --}}
            <div wire:key="product-wrapper-{{ $productItem->id }}">
                <a href="/products-{{ $productItem->id }}">
                    <!-- Use Spatie Media Library directly on the Eloquent model! -->
                    <livewire:product-card 
                        :product="$productItem" 
                        :thumb="$productItem->getFirstMediaUrl('default')" 
                        :showAddToCartToPage="true"
                        wire:key="product-card-{{ $productItem->id }}"
                    />
                </a>
            </div>
            @endforeach


        </div>
    </div>
</div>
