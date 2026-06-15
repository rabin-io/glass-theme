@props([
    'align' => 'center',
    'position' => 'bottom',
])

@php
    $alignClasses = match($align) {
        'start' => 'left-0',
        'end' => 'right-0',
        default => 'left-1/2 -translate-x-1/2',
    };

    $posClasses = match($position) {
        'top' => 'bottom-full mb-2',
        default => 'top-full mt-2',
    };
@endphp

<div {{ $attributes->class(['relative inline-block']) }} x-data="{ open: false }" @click.outside="open = false">
    <div @click="open = !open" class="cursor-pointer">
        {{ $trigger }}
    </div>

    <div
        x-show="open"
        x-cloak
        x-transition:enter="transition ease-out duration-150"
        x-transition:enter-start="opacity-0 scale-95"
        x-transition:enter-end="opacity-100 scale-100"
        x-transition:leave="transition ease-in duration-100"
        x-transition:leave-start="opacity-100 scale-100"
        x-transition:leave-end="opacity-0 scale-95"
        class="absolute z-50 {{ $posClasses }} {{ $alignClasses }} glass-surface-strong glass-highlight rounded-xl p-4 min-w-[200px]"
    >
        {{ $slot }}
    </div>
</div>
