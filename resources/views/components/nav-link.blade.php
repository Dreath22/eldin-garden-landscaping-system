@props(['active'])

@php
// If 'active' prop is true, use 'active'. Otherwise, keep it empty.
$classes = ($active ?? false) ? 'active' : '';
@endphp

<li>
    <a {{ $attributes->merge(['class' => $classes]) }}>
        {{ $slot }}
    </a>
</li>