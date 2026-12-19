@props(['active' => false])

@php
    $isAdmin = request()->routeIs('admin.*');

    $classes = $isAdmin
        ? ($active
            ? 'inline-flex h-14 items-center px-1 border-b-2 border-indigo-400 text-sm font-medium text-gray-900 transition duration-150 ease-in-out'
            : 'inline-flex h-14 items-center px-1 border-b-2 border-transparent text-sm font-medium text-gray-500 hover:text-gray-700 hover:border-gray-300 transition duration-150 ease-in-out')
        : ($active
            ? 'inline-flex h-14 items-center px-1 border-b-2 border-[#91b5a9] text-sm font-semibold text-white transition duration-150 ease-in-out'
            : 'inline-flex h-14 items-center px-1 border-b-2 border-transparent text-sm font-medium text-[#b8c1bd] hover:text-white hover:border-[#668b80] transition duration-150 ease-in-out');
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>