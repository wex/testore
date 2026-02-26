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
            <!-- Contact Section -->
            <div class="mb-8">

                <div class="flex items-center justify-between mb-4">
                    <h2 class="text-lg font-medium text-gray-900">Contact</h2>
                </div>


                <div class="grid grid-cols-2 gap-3">

                    <livewire:form.input
                        wire:model.live.debounce.250ms="email"
                        name="email"
                        value=""
                        type="email"
                        autocomplete="email"
                        label="Email"
                    >
                        @error('email')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </livewire:form.input>

                    <livewire:form.input
                        wire:model.live.debounce.250ms="phone"
                        name="phone"
                        value=""
                        type="tel"
                        autocomplete="tel"
                        label="Phone"
                    >
                        @error('phone')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </livewire:form.input>

                </div>

                <livewire:form.checkbox
                    wire:model.live="newsletter"
                    name="newsletter"
                    label="Email me with news and offers"
                    checked
                    value="1"
                >
                    @error('newsletter')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </livewire:form.checkbox>

            </div>

            <!-- Delivery Section -->
            <div class="mb-8">
                <h2 class="text-lg font-medium text-gray-900 mb-4">Delivery</h2>

                <div class="space-y-3">

                    <!-- First name / Last name -->
                    <div class="grid grid-cols-2 gap-3">
                        <livewire:form.input
                            wire:model.live.debounce.250ms="firstname"
                            name="firstname"
                            value=""
                            type="text"
                            label="First name"
                        >
                            @error('firstname')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </livewire:form.input>

                        <livewire:form.input
                            wire:model.live.debounce.250ms="lastname"
                            name="lastname"
                            value=""
                            type="text"
                            label="Last name"
                        >
                            @error('lastname')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </livewire:form.input>
                    </div>

                    <!-- Address -->
                    <livewire:form.input
                        wire:model.live.debounce.250ms="shipping_street"
                        name="shipping_street"
                        value=""
                        type="text"
                        label="Street address"
                    >
                        @error('shipping_street')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </livewire:form.input>
                    <livewire:form.input
                        wire:model.live.debounce.250ms="shipping_street2"
                        name="shipping_street2"
                        value=""
                        type="text"
                        label="Additional street address"
                    >
                        @error('shipping_street2')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </livewire:form.input>

                    <!-- City / Province / Postal code -->
                    <div class="grid grid-cols-2 gap-3">
                        <livewire:form.input
                            wire:model.live.debounce.250ms="shipping_zip"
                            name="shipping_zip"
                            value=""
                            type="text"
                            label="Zip code"
                        >
                            @error('shipping_zip')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </livewire:form.input>
                        <livewire:form.input
                            wire:model.live.debounce.250ms="shipping_city"
                            name="shipping_city"
                            value=""
                            type="text"
                            label="City"
                        >
                            @error('shipping_city')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </livewire:form.input>
                        <livewire:form.input
                            wire:model.live.debounce.250ms="shipping_country"
                            name="shipping_country"
                            value=""
                            type="text"
                            label="Country"
                        >
                            @error('shipping_country')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </livewire:form.input>
                    </div>
                </div>
            </div>

            <!-- Shipping Method Section -->
            <div class="mb-8">
                <h2 class="text-lg font-medium text-gray-900 mb-4">Shipping method</h2>
                <div class="bg-gray-100 rounded p-4">
                    <p class="text-sm text-gray-500 text-center">Enter your shipping address to view available shipping methods.</p>
                </div>
            </div>

            <!-- Payment Method Section -->
            <div class="mb-8">
                <h2 class="text-lg font-medium text-gray-900 mb-4">Payment method</h2>
                <div class="bg-gray-100 rounded p-4 grid grid-cols-2 gap-4">
                    <label for="payment_method_paytrail" class="payment-method">
                        <input wire:model.live="payment_method" type="radio" id="payment_method_paytrail" name="payment_method" value="paytrail">
                        Paytrail
                    </label>
                    <label for="payment_method_svea" class="payment-method">
                        <input wire:model.live="payment_method" type="radio" id="payment_method_svea" name="payment_method" value="svea">
                        Svea
                    </label>
                </div>
                @error('payment_method')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-8">
                <livewire:form.checkbox
                    wire:model.live="terms_accepted"
                    name="terms_accepted"
                    label="I accept the terms and conditions"
                    checked
                    value="1"
                >
                    @error('terms_accepted')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </livewire:form.checkbox>
            </div>

            <!-- Pay Now Button -->
            @if ($this->isValid)
                <button wire:click="submit" type="button" class="w-full bg-accent text-white py-4 rounded text-sm font-medium mb-8 cursor-pointer">
                    Pay
                </button>
            @else
                <button class="w-full bg-gray-500 text-white py-4 rounded text-sm font-medium mb-8">
                    Pay
                </button>
            @endif

        </div>

        <!-- Right Column - Order Summary -->
        <div class="bg-gray-50 p-8 lg:px-12 lg:py-8 border-l border-gray-200 lg:order-2 order-1">
            <div class="sticky top-0 py-4">
                <!-- Cart Items -->
                <div class="mb-6">
                    @foreach ($cart->items as $key => $row)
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
                        <span class="text-gray-900">@money($cart->getTotal(false))</span>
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
                        <span class="text-xl font-medium text-gray-900">@money($cart->getTotal(true))</span>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>
