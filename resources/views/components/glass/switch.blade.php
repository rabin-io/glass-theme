@props([
    'checked' => false,
    'label' => null,
    'description' => null,
    'color' => 'cyan',
])

<div {{ $attributes->class(['flex items-center gap-3']) }}
     x-data="{ on: {{ $checked ? 'true' : 'false' }} }"
>
    <button
        type="button"
        role="switch"
        :aria-checked="on"
        class="glass-switch-track flex-shrink-0"
        :style="on
            ? 'background: var(--glass-{{ $color }}-bg); border-color: var(--glass-{{ $color }}-text);'
            : ''"
        @click="on = !on"
    >
        <span
            class="glass-switch-thumb"
            :style="on
                ? 'transform: translateX(20px); background: var(--glass-{{ $color }}-text); box-shadow: 0 0 12px var(--glass-{{ $color }}-glow);'
                : ''"
        ></span>
    </button>
    @if($label || $description)
        <div>
            @if($label)
                <span class="text-sm font-medium" style="color: var(--glass-text);">{{ $label }}</span>
            @endif
            @if($description)
                <p class="text-xs mt-0.5" style="color: var(--glass-text-faint);">{{ $description }}</p>
            @endif
        </div>
    @endif
</div>
