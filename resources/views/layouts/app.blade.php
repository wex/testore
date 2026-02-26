<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">

        <title>{{ $title ?? config('app.name') }}</title>

        @vite(['resources/css/app.css', 'resources/js/app.js', 'resources/css/store.css'])

        @livewireStyles
    </head>
    <body class="store">

        <x-shared-header />

        <header class="header">

            <div class="flex justify-between p-4 wrap">

                <a href="{{ route('frontpage') }}">
                    <h1>{{ config('app.name') }}</h1>
                </a>

                <livewire:store.inline-cart />

            </div>

        </header>

        <main class="wrap bg-white shadow-lg">

            <livewire:store.cart />

            {{ $slot }}

        </main>

        <script>
            document.addEventListener('livewire:init', () => {
                Livewire.on('scroll-to-element', (event) => {
                    document.getElementById(event.elementId).scrollIntoView({ behavior: 'smooth' });
                });
            });
        </script>

        @livewireScripts
    </body>
</html>
