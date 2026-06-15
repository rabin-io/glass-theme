@props([
    'label',
    'color' => 'cyan',
])

<button
    {{ $attributes->class(['glass-surface-subtle glass-glow rounded-xl p-3.5 flex flex-col items-center gap-2 hover:bg-white/[0.06] transition-all group']) }}
    style="--glass-glow-color: var(--glass-{{ $color }}-glow);"
>
    <div class="rounded-lg p-2" style="background: var(--glass-{{ $color }}-bg); color: var(--glass-{{ $color }}-text);">
        {{ $icon }}
    </div>
    <span class="text-xs font-medium group-hover:opacity-80 transition-opacity" style="color: var(--glass-text-muted);">{{ $label }}</span>
</button>
