<x-layouts::app :title="__('Product Listings')">
    <div class="max-w-7xl mx-auto p-6 mt-10">

        <div class="flex justify-between items-center mb-6">
            <h1 class="text-3xl font-bold text-[var(--color-text)]">My Product Listings</h1>

            <!-- Quick Link to add another product -->
            <a href="/seller/form" class="px-4 py-2 bg-[var(--color-primary)] text-[var(--color-primary-fg)] rounded-lg font-semibold hover:opacity-90 transition-opacity shadow-sm">
                + Add New Product
            </a>
        </div>

        <!-- Render the Livewire Data Table Component -->
        <livewire:seller-product-table />

    </div>
</x-layouts::app>
