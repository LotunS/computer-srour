<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Computer Srour') }}</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="font-sans antialiased">

    <div class="min-h-screen bg-[var(--color-background)] flex flex-col">

        {{-- Header --}}
        <header class="bg-[var(--color-charcoal)] py-6">
            <div class="max-w-7xl mx-auto px-6">
                <a href="{{ route('home') }}" class="inline-flex items-center gap-3">
                    <x-application-logo class="w-14 h-14" />

                    <span class="text-white text-lg font-bold tracking-wide">
                        COMPUTER SROUR
                    </span>
                </a>
            </div>
        </header>

        {{-- Authentication Content --}}
        <main class="flex-1 flex items-center justify-center px-4 py-12 sm:px-6">
            <div class="w-full max-w-md">

                <div class="store-card rounded-2xl p-6 sm:p-8 shadow-lg">
                    {{ $slot }}
                </div>

                <p class="text-center text-sm text-[var(--color-muted)] mt-6">
                    &copy; {{ date('Y') }} Computer Srour. All rights reserved.
                </p>

            </div>
        </main>

    </div>

</body>

</html>