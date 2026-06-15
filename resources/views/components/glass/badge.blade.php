@props([
    'color' => 'cyan',
    'size' => 'md',
])

@php
    $sizeClass = $size === 'sm' ? 'rounded-lg p-1.5' : 'rounded-xl p-2.5';
@endphp

<div
    {{ $attributes->class(['glass-badge', $sizeClass]) }}
    style="background: var(--glass-{{ $color }}-bg); color: var(--glass-{{ $color }}-text);"
>
    {{ $slot }}
</div>
