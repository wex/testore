<div class="min-h-screen bg-gray-100">

    <!-- Header -->
    <header class="border-b border-gray-200 py-4 px-8 bg-white">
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

    <div class="max-w-5xl mx-auto px-4 py-8">

        <!-- Header -->
        <div class="flex items-start justify-between mb-6">
            <div>
                <h1 class="text-2xl font-bold text-gray-900 flex items-center">

                    Order #{{ 10000 + $order->reference }}

                    @if ($order->isPaid())
                        <small class="text-sm text-blue-500 ml-4">
                            Confirmed {{ $order->updated_at->format('j M') }}
                        </small>
                    @else
                        <small class="text-sm text-red-500 ml-4">
                            Payment pending
                        </small>
                    @endif

                </h1>
            </div>
        </div>

        @if (!$order->isPaid())
            <div class="bg-red-50 border border-red-200 rounded-lg p-4 mb-6">
                <p class="text-red-800 text-sm">
                    {{ __('Payment failed - try again!') }}
                </p>
                <a href="{{ route('payment.start', [$order->id, $invoice->id]) }}" class="inline-block mt-2 px-4 py-2 bg-accent text-white rounded text-sm font-medium hover:opacity-90 transition">
                    Pay now
                </a>
            </div>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-5 gap-6">

            <!-- Left Column -->
            <div class="lg:col-span-3 space-y-6">

                <!-- Tracking / Fulfillment Card -->
                <div class="bg-white rounded-lg border border-gray-200 p-6">

                    <!-- Timeline -->
                    <div class="relative pl-6 mb-6">
                        <div class="flex items-start">
                            <div class="absolute left-0 w-5 h-5 flex items-center justify-center">
                                <div class="w-2 h-2 bg-gray-900 rounded-full"></div>
                            </div>
                            <div class="ml-2">
                                <p class="text-sm font-bold text-gray-900">Confirmed</p>
                                <p class="text-xs text-gray-500">{{ $order->created_at->format('j M') }}</p>
                            </div>
                        </div>
                    </div>

                </div>

                <!-- Order Details Card -->
                <div class="bg-white rounded-lg border border-gray-200 p-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-x-8 gap-y-6">

                        <!-- Contact information -->
                        <div>
                            <h3 class="text-sm font-bold text-gray-900 mb-2">Contact information</h3>
                            <p class="text-sm text-gray-700">{{ $order->email }}</p>
                            <p class="text-sm text-gray-700">{{ $order->phone }}</p>
                        </div>

                        <!-- Payment -->
                        <div>
                            <h3 class="text-sm font-bold text-gray-900 mb-2">Payment</h3>
                            <p class="text-sm text-gray-700 capitalize">{{ $order->payment_method }} @money($order->getTotal(true)) EUR</p>
                            @if ($order->isPaid())
                                <p class="text-xs text-gray-500">Paid {{ $order->updated_at->format('j M') }}</p>
                            @else
                                <p class="text-xs text-red-500">Payment pending</p>
                            @endif
                        </div>

                        <!-- Shipping address -->
                        <div>
                            <h3 class="text-sm font-bold text-gray-900 mb-2">Shipping address</h3>
                            <div class="text-sm text-gray-700 space-y-0.5">
                                <p>{{ $order->firstname }} {{ $order->lastname }}</p>
                                <p>{{ $order->shipping_street }}</p>
                                @if ($order->shipping_street2)
                                    <p>{{ $order->shipping_street2 }}</p>
                                @endif
                                <p>{{ $order->shipping_zip }} {{ $order->shipping_city }}</p>
                                <p>{{ $order->shipping_country }}</p>
                            </div>
                        </div>

                        <!-- Billing address -->
                        <div>
                            <h3 class="text-sm font-bold text-gray-900 mb-2">Billing address</h3>
                            <div class="text-sm text-gray-700 space-y-0.5">
                                <p>{{ $order->firstname }} {{ $order->lastname }}</p>
                                <p>{{ $order->shipping_street }}</p>
                                @if ($order->shipping_street2)
                                    <p>{{ $order->shipping_street2 }}</p>
                                @endif
                                <p>{{ $order->shipping_zip }} {{ $order->shipping_city }}</p>
                                <p>{{ $order->shipping_country }}</p>
                            </div>
                        </div>

                    </div>
                </div>

            </div>

            <!-- Right Column - Order Summary -->
            <div class="lg:col-span-2">
                <div class="bg-white rounded-lg border border-gray-200 p-6">

                    <!-- Cart Items -->
                    <div class="mb-6">
                        @foreach ($order->rows as $key => $row)
                            <div class="flex items-center gap-4 mb-4">
                                <div class="relative">
                                    <div class="w-16 h-16 bg-gray-100 rounded border border-gray-200 overflow-hidden">
                                        @if ($row->getProduct())
                                            <img src="{{ $row->getProduct()->image(0, 160, 160) ?? asset('assets/images/placeholder.svg') }}" alt="{{ $row->title }}" class="w-full h-full object-cover" />
                                        @else
                                            <img src="{{ asset('assets/images/placeholder.svg') }}" alt="{{ $row->title }}" class="w-full h-full object-cover" />
                                        @endif
                                    </div>
                                    <span class="absolute -top-2 -right-2 bg-blue-500 text-white text-xs w-5 h-5 rounded-full flex items-center justify-center">
                                        {{ $row->quantity }}
                                    </span>
                                </div>
                                <div class="flex-1 min-w-0">
                                    <p class="text-sm font-medium text-gray-900">{{ $row->title }}</p>
                                    <p class="text-xs text-gray-500">{{ $row->variant ?? '' }}</p>
                                </div>
                                <p class="text-sm text-gray-900 whitespace-nowrap">@money($row->getTotal())</p>
                            </div>
                        @endforeach
                    </div>

                    <!-- Summary -->
                    <div class="space-y-2 pt-4 border-t border-gray-200">
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-600">Subtotal</span>
                            <span class="text-gray-900">@money($order->getTotal(false))</span>
                        </div>
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-600">Shipping</span>
                            <span class="text-gray-900">Free</span>
                        </div>
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-600">Taxes</span>
                            <span class="text-gray-900">@money($order->getTax())</span>
                        </div>
                    </div>

                    <!-- Total -->
                    <div class="flex justify-between items-baseline pt-4 mt-2 border-t border-gray-200">
                        <span class="text-base font-bold text-gray-900">Total</span>
                        <div class="text-right">
                            <span class="text-xs text-gray-500 mr-1">EUR</span>
                            <span class="text-xl font-bold text-gray-900">@money($order->getTotal(true))</span>
                        </div>
                    </div>

                </div>
            </div>

        </div>

    </div>
</div>
