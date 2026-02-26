{{-- resources/views/components/nav-link.blade.php --}}
@props(['active' => false, 'href' => '#'])

@php
    $classes = ($active ?? false)
        ? 'inline-flex items-center px-4 py-2 text-sm font-medium rounded-xl border transition-all duration-200 text-[var(--imr-green-700)] bg-[var(--imr-ivory-50)] border-[var(--imr-border)] shadow-sm'
        : 'inline-flex items-center px-4 py-2 text-sm font-medium rounded-xl border border-transparent transition-all duration-200 text-slate-600 hover:text-[var(--imr-green-700)] hover:bg-[var(--imr-ivory-50)] hover:border-[var(--imr-border)]';
@endphp

<a href="{{ $href }}" {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
