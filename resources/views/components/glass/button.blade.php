@props([
    'variant' => 'default',
    'size' => 'md',
    'glow' => false,
    'color' => 'cyan',
    'disabled' => false,
    'loading' => false,
    'pill' => false,
    'type' => 'button',
])

@php
    $radius = $pill ? 'rounded-full' : 'rounded-xl';
    $baseClasses = "glass-button inline-flex items-center justify-center gap-2 font-medium {$radius} transition-all";

    $variantClasses = match($variant) {
        'primary' => 'glass-surface-strong glass-highlight',
        'secondary' => 'glass-surface-subtle glass-hover',
        'outline' => 'border border-[var(--glass-border)] bg-transparent backdrop-blur-sm glass-hover',
        'ghost' => 'bg-transparent glass-hover',
        'success' => 'glass-surface glass-highlight',
        'destructive', 'danger' => 'glass-surface glass-highlight',
        default => 'glass-surface glass-highlight',
    };

    $sizeClasses = match($size) {
        'sm' => 'px-3 py-1.5 text-xs',
        'lg' => 'px-6 py-3 text-base',
        'icon' => 'p-2.5',
        default => 'px-4 py-2 text-sm',
    };

    $styles = [];
    if ($variant === 'destructive' || $variant === 'danger') {
        $styles[] = 'color: var(--glass-rose-text); border-color: var(--glass-rose-bg);';
    } elseif ($variant === 'success') {
        $styles[] = 'color: var(--glass-emerald-text); border-color: var(--glass-emerald-bg);';
    } elseif ($variant === 'ghost') {
        $styles[] = 'color: var(--glass-text-muted);';
    } else {
        $styles[] = 'color: var(--glass-text);';
    }
    if ($glow) {
        $styles[] = '--glass-glow-color: var(--glass-' . $color . '-glow);';
    }
    $inlineStyle = implode(' ', $styles);
@endphp

<button
    type="{{ $type }}"
    @if($disabled || $loading) disabled @endif
    @if($loading) aria-busy="true" @endif
    {{ $attributes->class([$baseClasses, $variantClasses, $sizeClasses, 'glass-glow' => $glow]) }}
    style="{{ $inlineStyle }}"
>
    @if($loading)
        <span class="size-3.5 rounded-full border-2 border-current border-t-transparent animate-spin" aria-hidden="true"></span>
    @endif
    {{ $slot }}
</button>
