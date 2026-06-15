@props([
    'percent',
    'color' => 'cyan',
    'label' => null,
    'current' => null,
    'goal' => null,
])

<div {{ $attributes }}>
    @if($label)
        <div class="flex items-center justify-between mb-2">
            <span class="text-sm" style="color: var(--glass-text-muted);">{{ $label }}</span>
            <span class="text-sm font-medium" style="color: var(--glass-text-muted);">{{ $percent }}%</span>
        </div>
    @endif

    <div class="glass-progress h-2">
        <div
            class="h-full rounded-full transition-[width] duration-1000 ease-out"
            style="width: {{ $percent }}%; background: linear-gradient(90deg, var(--glass-{{ $color }}-text), var(--glass-{{ $color }}-text)); box-shadow: 0 0 12px var(--glass-{{ $color }}-glow);"
        ></div>
    </div>

    @if($current !== null && $goal !== null)
        <div class="flex items-center justify-between mt-1.5">
            <span class="text-xs" style="color: var(--glass-text-faint);">{{ $current }}</span>
            <span class="text-xs" style="color: var(--glass-text-faint);">{{ $goal }}</span>
        </div>
    @endif
</div>
