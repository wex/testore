<section class="category" wire:key="category-{{ $category->id }}">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <h1 class="text-4xl font-normal text-gray-900 mb-8">{{ $category->title }}</h1>

        <div class="flex flex-wrap items-center justify-between gap-4 mb-8 border-b border-gray-200 pb-4">
            <div class="flex items-center gap-6">
                <span class="text-sm text-gray-600">Search:</span>
                <input type="text" wire:model="query" wire:keyup.debounce.500ms="search" class="border border-gray-200 rounded-md px-3 py-2 text-sm text-gray-700 focus:outline-none focus:ring-1 focus:ring-gray-200" placeholder="Search products...">
            </div>

            <div class="flex items-center gap-6">
                <span class="text-sm text-gray-500">{{ $this->products->total() }} products</span>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            @foreach ($this->products as $product)
                <livewire:category.product wire:key="product-{{ $product->id }}" :category="$category" :product="$product" />
            @endforeach
        </div>

        <div class="mt-12">
            {{ $this->products->links() }}
        </div>
    </div>
</section>
