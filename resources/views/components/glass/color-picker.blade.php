@props([
    'value' => '#06b6d4',
    'label' => null,
    'name' => null,
    'swatches' => ['#06b6d4', '#3b82f6', '#8b5cf6', '#ec4899', '#10b981', '#f59e0b', '#f43f5e'],
])

<div
    {{ $attributes->class(['glass-surface glass-highlight rounded-2xl p-4 space-y-3']) }}
    x-data="{ color: '{{ $value }}' }"
>
    @if($label)
        <div class="flex items-center justify-between">
            <span class="text-sm font-medium" style="color: var(--glass-text);">{{ $label }}</span>
            <span class="text-xs font-mono uppercase" style="color: var(--glass-text-muted);" x-text="color"></span>
        </div>
    @endif

    @if($name)
        <input type="hidden" name="{{ $name }}" :value="color" />
    @endif

    <div class="flex items-center gap-2 flex-wrap">
        @foreach($swatches as $swatch)
            <button
                type="button"
                aria-label="Select color {{ $swatch }}"
                @click="color = '{{ $swatch }}'"
                class="size-7 rounded-full transition-transform hover:scale-110 focus-visible:outline-2 focus-visible:outline-offset-2"
                :style="`background: {{ $swatch }}; box-shadow: ${color.toLowerCase() === '{{ strtolower($swatch) }}' ? '0 0 0 2px var(--glass-page-bg), 0 0 0 4px {{ $swatch }}' : 'inset 0 1px 1px rgba(255,255,255,0.4)'};`"
            ></button>
        @endforeach

        <label class="relative inline-flex items-center justify-center size-7 rounded-full glass-surface-subtle cursor-pointer overflow-hidden" title="Custom color">
            <input
                type="color"
                x-model="color"
                aria-label="Custom color"
                class="absolute inset-0 opacity-0 cursor-pointer w-full h-full"
            />
            <span class="size-4 rounded-full border" :style="`background: ${color}; border-color: var(--glass-border);`"></span>
        </label>
    </div>

    <div class="flex items-center gap-2">
        <span class="size-8 rounded-xl flex-shrink-0 border" :style="`background: ${color}; border-color: var(--glass-border);`"></span>
        <input
            type="text"
            x-model="color"
            aria-label="Hex color value"
            class="glass-input flex-1 rounded-xl px-3 py-1.5 text-xs font-mono uppercase"
            style="color: var(--glass-text);"
        />
    </div>
</div>
