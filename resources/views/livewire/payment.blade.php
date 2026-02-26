<div class="checkout min-h-screen bg-white">
    <!-- Header -->
    <header class="border-b border-gray-200 py-4 px-8">
        <div class="max-w-6xl mx-auto flex items-center justify-between">
            <div class="w-8"></div>
            <h1 class="text-xl tracking-[0.3em] font-light text-gray-900">
                <a href="{{ route('frontpage') }}">{{ config('app.name') }}</a>
            </h1>
            <a href="{{ route('cart') }}" class="text-gray-600 hover:text-gray-900">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                </svg>
            </a>
        </div>
    </header>

    <div class="grid grid-cols-1 lg:grid-cols-2 wrap">

        <!-- Left Column - Form -->
        <div class="p-8 lg:px-12 lg:py-8 w-full lg:order-1 order-2">

            {{ $slot }}

        </div>

        <!-- Right Column - Order Summary -->
        <div class="bg-gray-50 p-8 lg:px-12 lg:py-8 border-l border-gray-200 lg:order-2 order-1">
            <div class="sticky top-0 py-4">
                <!-- Cart Items -->
                <div class="mb-6">
                    @foreach ($order->rows as $key => $row)
                        <div class="flex items-center gap-4 mb-2">
                            <div class="relative">
                                <div class="w-16 h-16 bg-gray-200 rounded border border-gray-300 overflow-hidden">
                                    @if ($row->getProduct())
                                        <img src="{{ $row->getProduct()->image(0, 160, 160) ?? asset('assets/images/placeholder.svg') }}" alt="{{ $row->title }}" class="w-full h-full object-cover" />
                                    @else
                                        <img src="{{ asset('assets/images/placeholder.svg') }}" alt="{{ $row->title }}" class="w-full h-full object-cover" />
                                    @endif
                                </div>
                                <span class="absolute -top-2 -right-2 bg-gray-500 text-white text-xs w-5 h-5 rounded-full flex items-center justify-center">
                                    {{ $row->quantity }}
                                </span>
                            </div>
                            <div class="flex-1">
                                <p class="text-sm font-medium text-gray-900">{{ $row->title }}</p>
                                <p class="text-xs text-gray-500">{{ $row->variant ?? '' }}</p>
                            </div>
                            <p class="text-sm text-gray-900">@money($row->getTotal())</p>
                        </div>
                    @endforeach
                </div>

                <!-- Summary -->
                <div class="space-y-3 pt-6 border-t border-gray-200">
                    <div class="flex justify-between text-sm">
                        <span class="text-gray-600">Subtotal</span>
                        <span class="text-gray-900">@money($order->getTotal(false))</span>
                    </div>
                    <div class="flex justify-between text-sm">
                        <span class="text-gray-600">Shipping</span>
                        <span class="text-gray-500 text-xs">Enter shipping address</span>
                    </div>
                </div>

                <!-- Total -->
                <div class="flex justify-between items-center pt-6 mt-4">
                    <span class="text-lg font-medium text-gray-900">Total</span>
                    <div class="text-right">
                        <span class="text-xl font-medium text-gray-900">@money($order->getTotal(true))</span>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>
