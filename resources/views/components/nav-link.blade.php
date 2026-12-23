@props(['active'])

@php
$classes = ($active ?? false)
            ? 'inline-flex items-center h-full px-3 border-b-2 border-primary text-sm font-semibold text-primary focus:outline-none transition-colors'
            : 'inline-flex items-center h-full px-3 border-b-2 border-transparent text-sm font-semibold text-on-surface-variant hover:text-on-surface hover:border-outline-variant focus:outline-none transition-colors';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
