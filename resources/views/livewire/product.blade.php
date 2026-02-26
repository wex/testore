<article class="product grid grid-cols-1 lg:grid-cols-2 gap-8 lg:gap-16 max-w-6xl mx-auto p-4 lg:p-8">
    {{-- Product Images --}}
    <div class="space-y-4">
        {{-- Main Image --}}
        <div class="aspect-square bg-gray-100 flex items-center justify-center overflow-hidden">
            <img src="{{ $product->image(0, 800, 800) ?? asset('assets/images/placeholder.svg') }}"
                 alt="{{ $product->title }}"
                 class="w-full h-full object-contain">
        </div>

        {{-- Thumbnail Gallery --}}
        @if($product->images()->count() > 1)
        <div class="flex gap-2 overflow-x-auto">
            @foreach($product->images as $index => $image)
            <button class="w-20 h-20 flex-shrink-0 border border-gray-200 hover:border-gray-400 focus:border-black transition-colors">
                <img src="{{ $product->image($index, 160, 160) }}"
                     alt="{{ $product->title }}"
                     class="w-full h-full object-contain">
            </button>
            @endforeach
        </div>
        @endif
    </div>

    {{-- Product Details --}}
    <div class="space-y-6">
        {{-- Title --}}
        <h1 class="text-3xl lg:text-4xl font-normal">{{ $product->title }}</h1>

        {{-- Price --}}
        <p class="text-xl">@money($product->getPrice())</p>

        {{-- Quantity & Add to Cart --}}
        <livewire:product.buy :product="$product" />

        {{-- Description --}}
        <div class="text-sm leading-relaxed text-gray-800">
            {{ $product->description }}
        </div>
    </div>
</article>
