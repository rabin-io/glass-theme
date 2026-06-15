@props([
    'content' => '',
    'position' => 'top',
])

@php
    $posClasses = match($position) {
        'bottom' => 'top-full mt-2 left-1/2 -translate-x-1/2',
        'left' => 'right-full mr-2 top-1/2 -translate-y-1/2',
        'right' => 'left-full ml-2 top-1/2 -translate-y-1/2',
        default => 'bottom-full mb-2 left-1/2 -translate-x-1/2',
    };
@endphp

<div {{ $attributes->class(['relative inline-flex']) }}
     x-data="{ show: false }"
     x-on:mouseenter="show = true"
     x-on:mouseleave="show = false"
>
    {{ $slot }}

    <div
        x-show="show"
        x-transition.opacity.duration.150ms
        style="color: var(--glass-text);"
        class="absolute z-50 {{ $posClasses }} glass-surface-strong rounded-lg px-3 py-1.5 text-xs whitespace-nowrap pointer-events-none"
    >{{ $content }}</div>
</div>
