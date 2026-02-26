<x-layout>

    {{-- Hero Banner --}}
    <div class="relative w-full overflow-hidden" style="height: 420px;">
        <div class="absolute inset-0 bg-gradient-to-r from-slate-600/80 to-slate-400/60 z-10"></div>
        <div class="absolute inset-0 bg-slate-500 z-0">
            @php $heroCategory = \App\Models\Category::first(); @endphp
            @if ($heroCategory && $heroCategory->products()->first()?->image(0, 1400, 840))
                <img
                    src="{{ $heroCategory->products()->first()->image(0, 1400, 840) }}"
                    alt="Hero"
                    class="w-full h-full object-cover"
                >
            @endif
        </div>
        <div class="relative z-20 flex flex-col items-center justify-center h-full text-center text-white px-4">
            @if ($heroCategory)
                <h1 class="text-5xl font-light mb-3 drop-shadow">
                    {{  $heroCategory->title }}
                </h1>
                <p class="text-sm tracking-widest uppercase mb-8 opacity-90">
                    Lorem ipsum dolor sit amet
                </p>
                <a href="{{ route('category', ['slug' => $heroCategory->slug]) }}"
                   class="px-6 py-2 border border-white text-white text-sm hover:bg-white hover:text-gray-900 transition-colors duration-200">
                    Shop now
                </a>
            @endif
        </div>
    </div>

    {{-- Tagline Section --}}
    <div class="text-center py-14 px-4">
        <h2 class="text-3xl font-light text-gray-900 mb-3">
            Lorem ipsum dolor sit amet consectetur, adipisicing elit.
        </h2>
        <p class="text-sm text-gray-500 max-w-lg mx-auto">
            Quas reiciendis vero mollitia, odio odit quis. Accusantium, at. Iusto impedit amet accusantium quia expedita itaque eum saepe, exercitationem dignissimos optio eos?
        </p>
    </div>

    {{-- Featured Products --}}
    @php
        $featured = \App\Models\Product::with(['images'])->where('state', \App\ProductState::ACTIVE)->take(4)->get();
        $category = \App\Models\Category::first();
    @endphp
    <div class="px-4 pb-16 max-w-7xl mx-auto">
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-6">
            @foreach ($featured as $product)
                @php
                    $isSoldOut = $product->batch <= 0;
                    $isOnSale  = false;
                    $productCategory = $product->categories()->first() ?? $category;
                @endphp
                <a href="{{ $productCategory ? route('product', ['slug' => $productCategory->slug, 'sku' => $product->sku, 'uri' => $product->slug]) : '#' }}"
                   class="group block">
                    <div class="relative aspect-square bg-gray-100 mb-3 overflow-hidden">
                        <img
                            src="{{ $product->image(0, 600, 600) ?? asset('assets/images/placeholder.svg') }}"
                            alt="{{ $product->title }}"
                            class="w-full h-full object-contain mix-blend-multiply group-hover:scale-105 transition-transform duration-300"
                        >
                        @if ($isSoldOut)
                            <span class="absolute bottom-3 left-3 bg-gray-900 text-white text-xs font-medium px-2 py-1 rounded-full">Sold out</span>
                        @elseif ($isOnSale)
                            <span class="absolute bottom-3 left-3 bg-blue-600 text-white text-xs font-medium px-2 py-1 rounded-full">Sale</span>
                        @endif
                    </div>
                    <h3 class="text-sm text-gray-900 mb-1">{{ $product->title }}</h3>
                    <div class="flex items-center gap-2 text-sm">
                        <span class="text-gray-900">@money($product->getPrice())</span>
                    </div>
                </a>
            @endforeach
        </div>
    </div>

</x-layout>
