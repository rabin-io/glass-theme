@props([
    'name' => 'radio',
    'label' => '',
    'value' => '',
    'checked' => false,
    'color' => 'cyan',
])

<label
    {{ $attributes->class(['flex items-center gap-3 cursor-pointer group']) }}
    x-data
    @click="$dispatch('radio-change-{{ $name }}', '{{ $value }}')"
>
    <span
        class="size-5 rounded-full flex items-center justify-center transition-all flex-shrink-0"
        x-data="{ selected: {{ $checked ? 'true' : 'false' }} }"
        x-on:radio-change-{{ $name }}.window="selected = ($event.detail === '{{ $value }}')"
        :style="selected
            ? 'background: var(--glass-{{ $color }}-bg); border: 1.5px solid var(--glass-{{ $color }}-text); box-shadow: 0 0 8px var(--glass-{{ $color }}-glow);'
            : 'background: var(--glass-bg); border: 1.5px solid var(--glass-border);'"
    >
        <input
            type="radio"
            name="{{ $name }}"
            value="{{ $value }}"
            @if($checked) checked @endif
            class="sr-only"
        />
        <span
            class="size-2.5 rounded-full transition-transform"
            :style="selected ? 'background: var(--glass-{{ $color }}-text); box-shadow: 0 0 6px var(--glass-{{ $color }}-glow); transform: scale(1);' : 'transform: scale(0);'"
        ></span>
    </span>
    <span class="text-sm" style="color: var(--glass-text);">{{ $label }}</span>
</label>
