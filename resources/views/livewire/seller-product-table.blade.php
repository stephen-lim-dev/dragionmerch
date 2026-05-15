<?php

use Livewire\Component;
use App\Models\Product;
use Livewire\Attributes\Computed;
use Flux\Flux;

new class extends Component {
    // Step 1: We need to feed the table.
    // Write a method or a computed property here that grabs ONLY the current user's products.
    // Hint: `Product::where('uid', auth()->id())->get()`
    public $productListings = [];

    #[Computed]
    public function mount() {
       $this->productListings = Product::where('uid', auth()->id())->get();
    }

    public function delete($productId) {
        // Step 1: Find the product by its ID: Product::find($productId)
        // Step 2: Call the delete() method on that product (which will soft delete it!)
        // Step 3: Re-run your query to update $this->productListings so it disappears from the screen!
        // Hint: $this->mount();

        // Bonus: use Flux::toast() to show a success message!
        $productModel = new Product;
        $productModel->where('id', $productId)->delete();
        $this->mount();
        Flux::toast('Removed this product from the storefront. It will still be shown in order histories.');
    }
};
?>

<div class="bg-[var(--color-card)] border border-[var(--color-border)] rounded-lg shadow-md overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left text-sm text-[var(--color-text)]">
            <thead class="bg-[var(--color-bg)] text-[var(--color-text-muted)] uppercase border-b border-[var(--color-border)] text-xs font-bold">
                <tr>
                    <th scope="col" class="px-6 py-4">Image</th>
                    <th scope="col" class="px-6 py-4">Product Name</th>
                    <th scope="col" class="px-6 py-4">Base Price</th>
                    <th scope="col" class="px-6 py-4">Stock</th>
                    <th scope="col" class="px-6 py-4 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[var(--color-border)]">

                {{-- <!--
                    Step 2: Loop through your Eloquent data here using @foreach($products as $product).
                    Replace this static mock row with your dynamic variables!
                --> --}}
                @foreach ($productListings as $product)


                <tr class="hover:bg-[var(--color-bg)] transition-colors">

                    <!-- Product Image (Spatie Media) -->
                    <td class="px-6 py-4">
                        <!-- Step 3: Call $product->getFirstMediaUrl('default') here -->
                        <div class="w-14 h-14 rounded-lg bg-[var(--color-border)] flex items-center justify-center text-xs text-[var(--color-text-muted)] border border-[var(--color-border)] overflow-hidden">
                            <img src="{{ $product->getFirstMediaUrl('default') }}" >
                        </div>
                    </td>

                    <!-- Product Name & Tags -->
                    <td class="px-6 py-4">
                        <div class="font-semibold text-[var(--color-primary)]">
                            {{ $product->p_name ?? 'Vintage T-Shirt'}}
                        </div>

                        <!-- Render Categories as Badges -->
                        <div class="flex flex-wrap gap-1 mt-1">
                            @foreach($product->categories as $category)
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider bg-[var(--color-accent)] text-[var(--color-accent-foreground)] border border-[var(--color-border)]">
                                    {{ $category->c_name }}
                                </span>
                            @endforeach
                        </div>
                    </td>

                    <!-- Base Price -->
                    <td class="px-6 py-4 font-medium">
                        &#8369;{{ number_format($product->base_price, 2) ?? '250.00'}}
                    </td>

                    <!-- Stock Status -->
                    <td class="px-6 py-4">
                        <!-- Add an if-statement: If stock > 0 show Green, else show Red (var(--color-bad)) -->
                        @if($product->stock > 0)
                            <span class="px-2 py-1 rounded text-xs font-bold bg-[var(--color-good)] text-[var(--color-good-fg)]">
                                {{ $product->stock }}
                            </span>
                        @else
                            <span class="px-2 py-1 rounded text-xs font-bold bg-[var(--color-bad)] text-[var(--color-bad-fg)]">
                                {{ $product->stock }}
                            </span>
                        @endif
                    </td>

                    <!-- Actions -->
                    <td class="px-6 py-4 text-right space-x-3">
                        <a href="{{ route('edit-product', $product) }}" class="text-[var(--color-warn)] hover:underline font-semibold transition-opacity">Edit</a>

                        <!-- Wire up the click action and add a built-in confirmation prompt! -->
                        <button
                            wire:click="delete({{ $product->id }})"
                            wire:confirm="Are you sure you want to archive this product? It will be hidden from the store."
                            class="text-[var(--color-bad)] hover:underline font-semibold transition-opacity"
                        >
                            Delete
                        </button>
                    </td>
                </tr>

                {{-- <!--
                    Step 4: Don't forget an @empty state!
                    If they have no products, show a message spanning all columns (colspan="5")
                    saying "You haven't listed any products yet."
                --> --}}
                @endforeach
            </tbody>
        </table>
    </div>
</div>
