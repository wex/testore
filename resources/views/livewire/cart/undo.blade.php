<div id="undo-notification">
@if ($this->product)
    <div class="p-4 my-4 flex items-center justify-between gap-4 bg-gray-100">
        <h2>
            {{ $this->product->title }} was deleted from cart
        </h2>
        <div class="flex gap-2">
            <button wire:click="undo({{ $this->product }}, {{ $this->quantity }})" class="w-full py-3 px-6 text-white text-sm bg-accent transition-colors cursor-pointer text-nowrap">
                Add back to cart
            </button>
        </div>
    </div>
@endif
</div>
