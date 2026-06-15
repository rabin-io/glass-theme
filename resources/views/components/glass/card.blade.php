@props([
    'variant' => 'default',
    'glow' => false,
    'highlight' => true,
    'color' => null,
])

@php
    $surfaceClass = match($variant) {
        'strong' => 'glass-surface-strong',
        'subtle' => 'glass-surface-subtle',
        default => 'glass-surface',
    };

    $glowStyle = ($glow && $color)
        ? '--glass-glow-color: var(--glass-' . $color . '-glow);'
        : '';
@endphp

<div
    {{ $attributes->class([
        $surfaceClass,
        'rounded-2xl',
        'glass-highlight' => $highlight,
        'glass-glow' => $glow,
    ]) }}
    @if($glowStyle) style="{{ $glowStyle }}" @endif
>
    {{ $slot }}
</div>
