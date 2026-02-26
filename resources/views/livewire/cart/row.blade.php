<div wire:key="row-{{ $row->sku }}" class="grid grid-cols-12 gap-4 py-6 items-center max-md:grid-cols-6">

    {{-- Product Info --}}
    <div class="col-span-6 flex gap-4">
        {{-- Product Image --}}
        <div class="w-24 h-24 bg-gray-100 flex-shrink-0">
            @if ($row->getProduct())
                <img src="{{ $row->getProduct()->image(0, 160, 160) ?? asset('assets/images/placeholder.svg') }}" alt="{{ $row->title }}" class="w-full h-full object-cover">
            @else
                <img src="{{ asset('assets/images/placeholder.svg') }}" alt="{{ $row->title }}" class="w-full h-full object-cover">
            @endif
        </div>

        {{-- Product Details --}}
        @if ($row->getProduct())
        <a href="{{ route('product.redirect', ['sku' => $row->getProduct()->sku, 'uri' => $row->getProduct()->slug]) }}" class="flex flex-col justify-center">
            <h3 class="text-blue-800 font-medium">{{ $row->title }}</h3>
            <p class="text-gray-600">@money($row->getUnitTotal())</p>
        </a>
        @else
        <div class="flex flex-col justify-center">
            <h3 class="text-blue-800 font-medium">{{ $row->title }}</h3>
            <p class="text-gray-600">@money($row->getUnitTotal())</p>
        </div>
        @endif
    </div>

    {{-- Quantity Controls --}}
    <div class="col-span-4 flex items-center justify-start gap-4">
        <div class="flex items-center border border-gray-300">
            <button wire:click="decrease('{{ $index }}')" class="px-3 py-2 text-gray-600 hover:bg-gray-100 cursor-pointer">
                −
            </button>
            <span class="px-4 py-2 min-w-[3rem] text-center">{{ $row->quantity }}</span>
            <button wire:click="increase('{{ $index }}')" class="px-3 py-2 text-gray-600 hover:bg-gray-100 cursor-pointer">
                +
            </button>
        </div>
        <button wire:click="remove('{{ $index }}')" class="text-gray-500 hover:text-red-600 cursor-pointer">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
            </svg>
        </button>
    </div>

    {{-- Line Total --}}
    <div class="col-span-2 text-right">
        <span class="text-lg">@money($row->getTotal())</span>
    </div>

</div>
