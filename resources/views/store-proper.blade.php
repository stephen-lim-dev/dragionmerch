<x-layouts::app :title="__('Store')">
    <!-- Step 1: Main Container Wrapper -->
    <div class="container mx-auto px-4 py-8 bg-bg text-text">

        <!-- Marketplace Header Section -->
        <livewire:marketplace-header-controls />

        <div class="flex flex-col md:flex-row gap-8">

            <!-- Step 3: Seller/Vendor Filter Sidebar -->
            <!-- Why: A buyer->seller model requires a way for buyers to easily find their favorite sellers -->
            <livewire:store-sorter />


        </div>
    </div>
    @if(session('toast_message'))
        <div x-data x-init="Flux.toast('{{ session('toast_message') }}')"></div>
    @endif
</x-layouts::app>
