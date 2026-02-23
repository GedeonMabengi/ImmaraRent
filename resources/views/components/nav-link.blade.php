{{-- resources/views/components/nav-link.blade.php --}}
@props(['active' => false, 'href' => '#'])

@php
    $classes = ($active ?? false)
        ? 'inline-flex items-center px-4 py-2 text-sm font-medium text-indigo-600 bg-indigo-50 rounded-xl transition-all duration-200'
        : 'inline-flex items-center px-4 py-2 text-sm font-medium text-gray-600 hover:text-indigo-600 hover:bg-indigo-50 rounded-xl transition-all duration-200';
@endphp

<a href="{{ $href }}" {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>