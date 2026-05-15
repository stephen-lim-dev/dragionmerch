<?php

use Livewire\Component;
use App\Models\Order;
use Livewire\Attributes\Computed;

new class extends Component {

    // Step 1: Write a computed property to fetch the authenticated user's orders.
    // Make sure to eager load the products to avoid N+1 query problems!
    // Hint: `Order::where('uid', auth()->id())->with('products')->latest()->get();`

    #[Computed]
    public function orderHistory() {
        return Order::where('uid', auth()->id())->with('products')->latest()->get(); // Replace this empty array with your Eloquent query!
    }
};
?>

<div class="bg-[var(--color-card)] border border-[var(--color-border)] rounded-lg shadow-md overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left text-sm text-[var(--color-text)]">
            <thead class="bg-[var(--color-bg)] text-[var(--color-text-muted)] uppercase border-b border-[var(--color-border)] text-xs font-bold">
                <tr>
                    <th scope="col" class="px-6 py-4">Order ID</th>
                    <th scope="col" class="px-6 py-4">Date</th>
                    <th scope="col" class="px-6 py-4">Items Summary</th>
                    <th scope="col" class="px-6 py-4">Total Amount</th>
                    <th scope="col" class="px-6 py-4">Status</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[var(--color-border)]">

                {{-- <!--
                    Step 2: Loop through your Eloquent data here using @forelse($this->orderHistory as $order).
                    Replace this static mock row with your dynamic variables!
                --> --}}
                @forelse ($this->orderHistory() as $order)
                <tr class="hover:bg-[var(--color-bg)] transition-colors">

                    <!-- Order ID -->
                    <td class="px-6 py-4 font-semibold text-[var(--color-primary)]">
                        #{{ $order->id }}
                    </td>

                    <!-- Order Date -->
                    <td class="px-6 py-4 text-[var(--color-text-muted)]">
                        {{ $order->created_at->format('M d, Y') }}
                    </td>

                    <!-- Items Summary -->
                    <td class="px-6 py-4">
                        <ul class="list-disc list-inside text-sm space-y-1">
                            @foreach($order->products as $product)
                                <li>{{ $product->p_name }} (x{{ $product->pivot->qty }})</li>
                            @endforeach
                        </ul>
                    </td>

                    <!-- Total Price -->
                    <td class="px-6 py-4 font-bold">
                        &#8369;{{ number_format($order->total_item_amount, 2) }}

                    <!-- Status -->
                    <td class="px-6 py-4">
                        <span class="px-2 py-1 rounded text-xs font-bold bg-[var(--color-good)] text-[var(--color-good-fg)]">
                            {{ $order->status }}
                        </span>
                    </td>
                </tr>
                @empty
                <tr >
                    <td class="col-span-5 px-6 py-4">You have no order history.</td>
                </tr>
                @endforelse

                {{-- <!--
                    Step 4: Don't forget your @empty state!
                --> --}}

            </tbody>
        </table>
    </div>
</div>
