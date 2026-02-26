<article class="product group border border-gray-200" wire:loading.class="opacity-50" wire:key="product-{{ $product->id }}">
    <a href="{{ route('product', ['slug' => $category->slug, 'sku' => $product->sku, 'uri' => $product->slug]) }}" class="block">
        <div class="relative aspect-square bg-gray-100 overflow-hidden">
            <img
                src="{{ $product->image(0, 600, 600) ?? asset('assets/images/placeholder.svg') }}"
                alt="{{ $product->title }}"
                class="w-full h-full object-contain mix-blend-multiply group-hover:scale-105 transition-transform duration-300"
            >
        </div>
        <div class="flex flex-wrap md:flex-nowrap items-start justify-between gap-2 p-4">
            <h2 class="text-lg text-gray-900">{{ $product->title }}</h2>
            <div class="text-lg">
                <span class="text-sm text-gray-900">@money($product->getPrice())</span>
            </div>
        </div>
    </a>
</article>
