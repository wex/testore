<div class="flex flex-col md:flex-row gap-4 items-end justify-start">
    {{-- Quantity Selector --}}
    <div>
        <label class="block text-sm text-gray-600">Quantity</label>
        <div class="inline-flex items-center border border-gray-300">
            <button type="button"
                    wire:click="decrement"
                    class="w-10 h-10 flex items-center justify-center bg-white text-gray-600 hover:text-black transition-colors cursor-pointer">
                <span class="text-lg">−</span>
            </button>
            <input type="number"
                   wire:model.live="quantity"
                   min="1"
                   class="w-12 h-10 text-center border-x border-gray-300 bg-white focus:outline-none [appearance:textfield] [&::-webkit-outer-spin-button]:appearance-none [&::-webkit-inner-spin-button]:appearance-none">
            <button type="button"
                    wire:click="increment"
                    class="w-10 h-10 flex items-center justify-center bg-white text-gray-600 hover:text-black transition-colors cursor-pointer">
                <span class="text-lg">+</span>
            </button>
        </div>
    </div>

    {{-- Action Buttons --}}
    <div>
        <button type="button"
                wire:click="buy"
                class="w-full py-3 px-6 text-white text-sm bg-accent transition-colors cursor-pointer">
            Add to cart
        </button>
    </div>
</div>
