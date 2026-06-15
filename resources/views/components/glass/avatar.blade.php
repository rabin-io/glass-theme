@props([
    'src' => null,
    'initials' => '',
    'size' => 'md',
    'color' => 'cyan',
])

@php
    $sizeClasses = match($size) {
        'sm' => 'size-8 text-xs',
        'lg' => 'size-12 text-base',
        'xl' => 'size-16 text-lg',
        default => 'size-10 text-sm',
    };
@endphp

<div
    {{ $attributes->class(['relative inline-flex items-center justify-center rounded-full overflow-hidden', $sizeClasses]) }}
    style="background: var(--glass-{{ $color }}-bg); border: 2px solid var(--glass-border); box-shadow: 0 4px 16px var(--glass-shadow);"
>
    @if($src)
        <img src="{{ $src }}" alt="" class="size-full object-cover" />
    @else
        <span class="font-semibold select-none" style="color: var(--glass-{{ $color }}-text);">{{ $initials }}</span>
    @endif
</div>
