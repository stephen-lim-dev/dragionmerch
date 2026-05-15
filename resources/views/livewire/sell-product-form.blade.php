<?php

use Livewire\Component;
use Livewire\WithFileUploads;
use App\Models\Product;
use App\Models\Category;
use Flux\Flux;
use Livewire\Attributes\Validate;
use Livewire\Attributes\Computed;

new class extends Component
{
    use WithFileUploads;

    // Model properties for App\Models\Product
    #[Validate('required|string|max:255')]
    public $p_name;

    #[Validate('string')]
    public $p_description;
    #[Validate('required|numeric|min:0')]
    public $base_price;
    #[Validate('required|integer|min:1')]
    public $stock = 1;
    #[Validate('nullable|image|max:2048')]
    public $image;

    // Array to hold the selected category IDs
    #[Validate('array')]
    public $selected_categories = [];

    public ?Product $product = null;

    // Computed property to fetch all available categories for the form
    #[Computed]
    public function availableCategories()
    {
        return Category::all();
    }

    public function mount(?Product $product = null) {
        if ($product && $product->exists) {
            $this->product = $product;
            $this->p_name = $product->p_name;
            $this->p_description = $product->p_description;
            $this->base_price = $product->base_price;
            $this->stock = $product->stock;
        }
    }

    public function save()
    {
        $this->validate();
        if ($this->product) {
            $this->product->update([
                'p_name' => $this->p_name,
                'p_description' => $this->p_description,
                'base_price' => $this->base_price,
                'stock' => $this->stock
            ]);
            $productModel = $this->product;
            Flux::toast('Successfully edited your item!');
        } else {
            $productModel = Product::create([
                'uid' => auth()->id(),
                'p_name' => $this->p_name,
                'p_description' => $this->p_description,
                'base_price' => $this->base_price,
                'stock' => $this->stock
            ]);

            // Step 1: Attach the selected categories!
            if (!empty($this->selected_categories)) {
                $productModel->categories()->sync($this->selected_categories);
            }

            $user = auth()->user();

            if (! $user->hasRole('seller')) {
                $user->assignRole('seller');
                Flux::toast('Successfully added your item, you\'re now a seller on our platform!');
            } else {
                Flux::toast('Successfully added your item! Check the store to see it displayed!');

            }
        }
// ... after your create/update logic ...

        if ($this->image) {
            if ($this->product) {
                $productModel->clearMediaCollection('default');
            }
            // Add the new file (works for both edit and create!)
            $productModel->addMedia($this->image)->toMediaCollection('default');

        } elseif (!$this->product) {
            // They are creating a new product but DID NOT upload an image
            $productModel->addMediaFromUrl('https://i.pinimg.com/474x/44/81/23/448123581753a046819bda0061fd2876.jpg')->toMediaCollection('default');
        }

    }
};
?>

<div>
    <!-- Expanded the max-width to accommodate two columns -->
    <div class="max-w-5xl mx-auto p-6 mt-10 rounded-lg shadow-md bg-[var(--color-card)] border border-[var(--color-border)] text-[var(--color-text)]">

        <h2 class="text-2xl font-bold mb-6 text-[var(--color-primary)]">Sell Your Product</h2>

        <!-- Created a Grid Layout: 1 column on mobile, 2 columns on medium screens and up -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">

            <!-- Left Column: The Form -->
            <form wire:submit="save" class="space-y-6">

                <!-- Product Name -->
                <flux:field>
                    <flux:label>Product Name</flux:label>
                    <flux:input wire:model="p_name" placeholder="e.g. Vintage T-Shirt" />
                    <flux:error name="p_name" />
                </flux:field>

                <!-- Tags / Categories Selection -->
                <flux:field>
                    <flux:label>Product Tags / Categories</flux:label>
                    <div class="flex flex-wrap gap-2 mt-2">
                        @foreach($this->availableCategories as $category)
                            <label class="inline-flex items-center space-x-2 cursor-pointer">
                                <input type="checkbox" wire:model="selected_categories" value="{{ $category->id }}" class="rounded text-[var(--color-primary)] focus:ring-[var(--color-primary)] bg-[var(--color-bg)] border-[var(--color-border)]">
                                <span class="text-sm">{{ $category->c_name }}</span>
                            </label>
                        @endforeach
                    </div>
                </flux:field>

                <!-- Product Description -->
                <flux:field>
                    <flux:label>Description</flux:label>
                    <flux:textarea wire:model="p_description" placeholder="Describe the item..." rows="4" />
                    <flux:error name="p_description" />
                </flux:field>

                <div class="grid grid-cols-2 gap-4">
                    <!-- Base Price -->
                    <flux:field>
                        <flux:label>Base Price (&#8369;)</flux:label>
                        <flux:input type="number" step="0.01" wire:model="base_price" placeholder="0.00" />
                        <flux:error name="base_price" />
                    </flux:field>

                    <!-- Stock Quantity -->
                    <flux:field>
                        <flux:label>Stock Available</flux:label>
                        <flux:input type="number" wire:model="stock" min="1" />
                        <flux:error name="stock" />
                    </flux:field>
                </div>

                <!-- Product Image Input (Preview moved to right column) -->
                <flux:field>
                    <flux:label>Product Image</flux:label>
                    <flux:input type="file" wire:model="image" accept="image/*" />
                    <flux:error name="image" />
                </flux:field>

                <!-- Submit Button -->
                <div class="flex justify-end pt-4">
                    <flux:button type="submit" variant="primary" class="bg-[var(--color-primary)] text-[var(--color-primary-fg)]">
                        List Product
                    </flux:button>
                </div>

            </form>

            <!-- Right Column: The Image Preview -->
            <div class="flex flex-col items-center justify-center border-2 border-dashed border-[var(--color-border)] rounded-lg p-4 bg-[var(--color-bg)] min-h-[300px]">
                @if ($image && method_exists($image, 'isPreviewable') && $image->isPreviewable())
                    <!-- 1. Show the NEW file being uploaded -->
                    <img src="{{ $image->temporaryUrl() }}" class="max-w-full max-h-[400px] object-cover rounded-lg shadow-sm border border-[var(--color-border)]">
                @elseif ($product && $product->hasMedia('default'))
                    <!-- 2. Show the EXISTING file from the database -->
                    <img src="{{ $product->getFirstMediaUrl('default') }}" class="max-w-full max-h-[400px] object-cover rounded-lg shadow-sm border border-[var(--color-border)]">
                    <p class="text-xs text-[var(--color-text-muted)] mt-2">Current Image (Upload a new one to replace)</p>
                @else
                    <!-- 3. Show the empty state -->
                    <div class="text-center text-[var(--color-text-muted)] space-y-3"> ... </div>
                @endif
            </div>

        </div> <!-- End Grid -->
    </div>
</div>
