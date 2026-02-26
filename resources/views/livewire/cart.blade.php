<div class="max-w-5xl mx-auto px-4 py-8">

    {{-- Header --}}
    <div class="flex items-center justify-between mb-8">
        <h1 class="text-4xl font-light">Your cart</h1>
        <a href="/" class="text-blue-600 hover:underline">Continue shopping</a>
    </div>

    <livewire:cart.undo />

    @if ($cart->isEmpty())
        <p class="text-gray-500">Cart is empty</p>
    @else

        {{-- Column Headers --}}
        <div class="grid grid-cols-12 gap-4 text-xs text-gray-500 uppercase tracking-wide pb-4 border-b border-gray-200">
            <div class="col-span-6 text-left">Product</div>
            <div class="col-span-4 text-left">Quantity</div>
            <div class="col-span-2 text-right">Total</div>
        </div>

        {{-- Cart Items --}}
        <div class="divide-y divide-gray-100">
            @foreach ($cart->items as $key => $row)
                <livewire:cart.row :key="$key" :index="$key" :row="$row" />
            @endforeach
        </div>

        {{-- Divider --}}
        <div class="border-t border-gray-200 mt-8 pt-8">

            {{-- Estimated Total --}}
            <div class="flex justify-end items-center gap-4 mb-2 text-sm text-gray-500">
                <span>Estimated total excl. taxes</span>
                <span class="text-lg">@money($cart->getTotal(false))</span>
            </div>
            <div class="flex justify-end items-center gap-4 mb-2">
                <span class="text-gray-600">Estimated total incl. taxes</span>
                <span class="text-xl">@money($cart->getTotal(true))</span>
            </div>

            {{-- Checkout Button --}}
            <div class="flex justify-end">
                <a href="{{ route('checkout') }}" class="bg-accent text-white px-16 py-4 text-center transition-colors cursor-pointer">
                    Checkout
                </a>
            </div>

        </div>

    @endif

</div>
