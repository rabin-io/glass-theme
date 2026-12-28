@props([
    'options' => [],
    'active' => null,
    'size' => 'md',
    'name' => null,
])

@php
    $normalized = [];
    foreach ($options as $option) {
        $normalized[] = is_array($option)
            ? ['value' => (string) ($option['value'] ?? $option['label']), 'label' => (string) ($option['label'] ?? $option['value'])]
            : ['value' => (string) $option, 'label' => (string) $option];
    }
    $initial = $active !== null ? (string) $active : ($normalized[0]['value'] ?? '');
    $padClasses = $size === 'sm' ? 'px-3 py-1 text-xs' : 'px-4 py-1.5 text-sm';
@endphp

<div
    {{ $attributes->class(['inline-flex items-center glass-surface rounded-full p-1 gap-0.5']) }}
    role="radiogroup"
    x-data="{ selected: '{{ e($initial) }}' }"
>
    @if($name)
        <input type="hidden" name="{{ $name }}" :value="selected" />
    @endif

    @foreach($normalized as $opt)
        <button
            type="button"
            role="radio"
            :aria-checked="selected === '{{ e($opt['value']) }}'"
            @click="selected = '{{ e($opt['value']) }}'; $dispatch('glass-segment-change', { value: '{{ e($opt['value']) }}' })"
            class="{{ $padClasses }} rounded-full font-medium transition-all duration-200"
            :class="selected === '{{ e($opt['value']) }}' ? 'glass-surface-strong' : 'glass-hover'"
            :style="selected === '{{ e($opt['value']) }}' ? 'color: var(--glass-text);' : 'color: var(--glass-text-muted);'"
        >
            {{ $opt['label'] }}
        </button>
    @endforeach
</div>
