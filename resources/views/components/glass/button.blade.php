@props([
    'variant' => 'default',
    'size' => 'md',
    'glow' => false,
    'color' => 'cyan',
    'disabled' => false,
    'type' => 'button',
])

@php
    $baseClasses = 'glass-button inline-flex items-center justify-center gap-2 font-medium rounded-xl transition-all';

    $variantClasses = match($variant) {
        'primary' => 'glass-surface-strong text-white',
        'outline' => 'border border-[var(--glass-border)] bg-transparent backdrop-blur-sm',
        'ghost' => 'bg-transparent hover:bg-white/[0.06]',
        'destructive' => 'glass-surface border-[var(--glass-rose-bg)]',
        default => 'glass-surface',
    };

    $sizeClasses = match($size) {
        'sm' => 'px-3 py-1.5 text-xs',
        'lg' => 'px-6 py-3 text-base',
        'icon' => 'p-2.5',
        default => 'px-4 py-2 text-sm',
    };

    $glowStyle = $glow ? '--glass-glow-color: var(--glass-' . $color . '-glow);' : '';
@endphp

<button
    type="{{ $type }}"
    @if($disabled) disabled @endif
    {{ $attributes->class([$baseClasses, $variantClasses, $sizeClasses, 'glass-glow' => $glow]) }}
    @if($glowStyle) style="{{ $glowStyle }}" @endif
>
    {{ $slot }}
</button>
