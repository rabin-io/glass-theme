@props([
    'value' => 50,
    'min' => 0,
    'max' => 100,
    'label' => null,
    'showValue' => false,
    'color' => 'cyan',
])

<div
    {{ $attributes }}
    x-data="{
        value: {{ $value }},
        min: {{ $min }},
        max: {{ $max }},
        get percent() { return ((this.value - this.min) / (this.max - this.min)) * 100; }
    }"
>
    @if($label || $showValue)
        <div class="flex items-center justify-between mb-2">
            @if($label)
                <span class="text-sm font-medium" style="color: var(--glass-text-muted);">{{ $label }}</span>
            @endif
            <span x-show="{{ $showValue ? 'true' : 'false' }}" class="text-sm font-medium" style="color: var(--glass-text);" x-text="value"></span>
        </div>
    @endif
    <div class="relative py-2">
        <div class="glass-slider-track">
            <div
                class="absolute inset-y-0 left-0 rounded-full"
                :style="`width: ${percent}%; background: var(--glass-{{ $color }}-text); box-shadow: 0 0 8px var(--glass-{{ $color }}-glow);`"
            ></div>
        </div>
        <input
            type="range"
            :min="min"
            :max="max"
            x-model="value"
            class="absolute inset-0 w-full opacity-0 cursor-pointer"
        />
        <div
            class="glass-slider-thumb absolute top-1/2 -translate-y-1/2 -translate-x-1/2 pointer-events-none"
            :style="`left: ${percent}%; border-color: var(--glass-{{ $color }}-text); box-shadow: 0 0 12px var(--glass-{{ $color }}-glow);`"
        ></div>
    </div>
</div>
