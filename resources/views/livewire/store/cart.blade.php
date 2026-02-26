<div id="cart-notification">
@if ($this->product)
    <div class="p-8 grid grid-cols-1 md:grid-cols-2 items-center justify-between gap-4 bg-gray-100">
        <h2>
            {{ $this->quantity }}
            &times;
            {{ $this->product->title }} added to cart
        </h2>
        <div class="flex gap-2 justify-end">
            <a href="{{ route('cart') }}" class="py-3 px-6 text-white text-sm bg-black transition-colors cursor-pointer text-nowrap">
                View cart
            </a>
            <a href="{{ route('checkout') }}" class="py-3 px-6 text-white text-sm bg-accent transition-colors cursor-pointer text-nowrap">
                Order now!
            </a>
        </div>
    </div>
@endif
</div>
