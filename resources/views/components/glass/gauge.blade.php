@props([
    'value' => 0,
    'label' => null,
    'size' => 'md',
    'color' => 'cyan',
])

@php
    $dimensions = match($size) {
        'sm' => ['size' => 80, 'stroke' => 6, 'text' => 'text-lg'],
        'lg' => ['size' => 160, 'stroke' => 10, 'text' => 'text-3xl'],
        default => ['size' => 120, 'stroke' => 8, 'text' => 'text-2xl'],
    };
    $radius = ($dimensions['size'] - $dimensions['stroke']) / 2;
    $circumference = 2 * pi() * $radius;
    $arcLength = $circumference * 0.75;
@endphp

<div
    {{ $attributes->class(['inline-flex flex-col items-center gap-2']) }}
    x-data="{
        value: 0,
        target: {{ $value }},
        circumference: {{ $arcLength }},
        init() {
            setTimeout(() => this.value = this.target, 100);
        },
        get offset() {
            return this.circumference - (this.value / 100) * this.circumference;
        }
    }"
>
    <div class="relative" style="width: {{ $dimensions['size'] }}px; height: {{ $dimensions['size'] }}px;">
        <svg class="w-full h-full -rotate-[135deg]" viewBox="0 0 {{ $dimensions['size'] }} {{ $dimensions['size'] }}">
            <circle
                cx="{{ $dimensions['size'] / 2 }}"
                cy="{{ $dimensions['size'] / 2 }}"
                r="{{ $radius }}"
                fill="none"
                stroke="var(--glass-border-subtle)"
                stroke-width="{{ $dimensions['stroke'] }}"
                stroke-dasharray="{{ $arcLength }}"
                stroke-dashoffset="0"
                stroke-linecap="round"
            />
            <circle
                cx="{{ $dimensions['size'] / 2 }}"
                cy="{{ $dimensions['size'] / 2 }}"
                r="{{ $radius }}"
                class="glass-gauge-arc"
                stroke="var(--glass-{{ $color }}-text)"
                stroke-width="{{ $dimensions['stroke'] }}"
                :stroke-dasharray="circumference"
                :stroke-dashoffset="offset"
                style="filter: drop-shadow(0 0 6px var(--glass-{{ $color }}-glow));"
            />
        </svg>
        <div class="absolute inset-0 flex items-center justify-center">
            <span class="{{ $dimensions['text'] }} font-semibold" style="color: var(--glass-text);" x-text="Math.round(value) + '%'"></span>
        </div>
    </div>
    @if($label)
        <span class="text-sm" style="color: var(--glass-text-muted);">{{ $label }}</span>
    @endif
</div>
