<x-layouts::app :title="__('Order History')">
    <div class="max-w-7xl mx-auto p-6 mt-10">

        <div class="mb-6">
            <h1 class="text-3xl font-bold text-[var(--color-text)]">My Order History</h1>
            <p class="text-[var(--color-text-muted)] mt-1">View and track all your past purchases from Dragion Merch.</p>
        </div>

        <!-- Render the Livewire History Table Component -->
        <livewire:history-table />

    </div>
</x-layouts::app>
