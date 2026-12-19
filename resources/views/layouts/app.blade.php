<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Computer Srour') }}</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
    <link rel="icon" type="image/svg+xml" href="{{ asset(config('branding.icon_path')) }}">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="font-sans antialiased">

    @if (request()->routeIs('admin.*'))
        <div class="min-h-screen bg-[var(--color-background)]">
            @include('layouts.admin-navigation')

            <div class="flex items-stretch">
                @include('layouts.admin-sidebar')

                <div class="relative z-0 min-w-0 flex-1">

                    {{-- Page Header --}}
                    @isset($header)
                        <header>
                            {{ $header }}
                        </header>
                    @endisset

                    <main>
                        {{ $slot }}
                    </main>

                </div>
            </div>
        </div>
    @else
        <div class="min-h-screen bg-[var(--color-background)]">

            @include('layouts.navigation')

            @isset($header)
                <header class="bg-[var(--color-charcoal)] shadow">
                    <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                        {{ $header }}
                    </div>
                </header>
            @endisset

            <main>
                {{ $slot }}
            </main>

        </div>
    @endif

    <script>
        window.flashMessages = {
            success: @json(session('success')),
            error: @json(session('error')),
        };
    </script>
</body>

</html>