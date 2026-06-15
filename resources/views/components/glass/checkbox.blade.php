@props([
    'label' => '',
    'checked' => false,
    'color' => 'cyan',
    'name' => null,
    'value' => '1',
])

<label {{ $attributes->class(['flex items-center gap-3 cursor-pointer group']) }}
       x-data="{ checked: {{ $checked ? 'true' : 'false' }} }"
>
    @if($name)
        <input type="hidden" name="{{ $name }}" :value="checked ? '{{ e($value) }}' : ''" />
    @endif
    <button
        type="button"
        role="checkbox"
        :aria-checked="checked"
        class="size-5 rounded-md flex items-center justify-center transition-all flex-shrink-0"
        :style="checked
            ? 'background: var(--glass-{{ $color }}-bg); border: 1.5px solid var(--glass-{{ $color }}-text); box-shadow: 0 0 8px var(--glass-{{ $color }}-glow);'
            : 'background: var(--glass-bg); border: 1.5px solid var(--glass-border);'"
        @click="checked = !checked"
    >
        <svg x-show="checked" x-transition.scale class="size-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3" :style="'color: var(--glass-{{ $color }}-text);'"><path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" /></svg>
    </button>
    <span class="text-sm" style="color: var(--glass-text);">{{ $label }}</span>
</label>
