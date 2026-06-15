@props([
    'options' => [],
    'placeholder' => 'Select an option',
    'label' => null,
    'groups' => null,
    'name' => null,
    'value' => null,
])

@php
    $initialLabel = '';
    $initialValue = $value ?? ($name ? old($name) : null);
    if ($initialValue !== null) {
        if ($groups) {
            foreach ($groups as $group) {
                foreach ($group['options'] as $option) {
                    if (($option['value'] ?? $option) == $initialValue) {
                        $initialLabel = $option['label'] ?? $option;
                        break 2;
                    }
                }
            }
        } else {
            foreach ($options as $option) {
                if (($option['value'] ?? $option) == $initialValue) {
                    $initialLabel = $option['label'] ?? $option;
                    break;
                }
            }
        }
    }
@endphp

<div {{ $attributes }} x-data="{ open: false, selected: {{ $initialValue !== null ? "'" . e($initialValue) . "'" : 'null' }}, selectedLabel: '{{ e($initialLabel) }}' }" @click.outside="open = false">
    @if($label)
        <label class="block text-sm font-medium mb-2" style="color: var(--glass-text-muted);">{{ $label }}</label>
    @endif

    @if($name)
        <input type="hidden" name="{{ $name }}" :value="selected" />
    @endif

    <button
        type="button"
        class="glass-input w-full rounded-xl px-4 py-2.5 text-sm text-left flex items-center justify-between"
        style="color: var(--glass-text);"
        @click="open = !open"
    >
        <span x-text="selectedLabel || '{{ $placeholder }}'" :style="!selectedLabel ? 'color: var(--glass-text-faint);' : ''"></span>
        <svg class="size-4 transition-transform" :class="open ? 'rotate-180' : ''" style="color: var(--glass-text-muted);" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5" /></svg>
    </button>

    <div
        x-show="open"
        x-transition:enter="transition ease-out duration-150"
        x-transition:enter-start="opacity-0 -translate-y-1"
        x-transition:enter-end="opacity-100 translate-y-0"
        x-transition:leave="transition ease-in duration-100"
        x-transition:leave-start="opacity-100 translate-y-0"
        x-transition:leave-end="opacity-0 -translate-y-1"
        x-cloak
        class="glass-surface-strong rounded-xl mt-1 py-1 z-50 relative max-h-60 overflow-y-auto glass-scrollbar"
    >
        @if($groups)
            @foreach($groups as $group)
                <div class="px-3 py-1.5 text-xs font-medium uppercase tracking-wider" style="color: var(--glass-text-faint);">{{ $group['label'] }}</div>
                @foreach($group['options'] as $option)
                    <button
                        type="button"
                        class="w-full px-4 py-2 text-sm text-left hover:bg-white/[0.06] transition-colors"
                        style="color: var(--glass-text);"
                        @click="selected = '{{ $option['value'] }}'; selectedLabel = '{{ $option['label'] }}'; open = false"
                    >{{ $option['label'] }}</button>
                @endforeach
            @endforeach
        @else
            @foreach($options as $option)
                <button
                    type="button"
                    class="w-full px-4 py-2 text-sm text-left hover:bg-white/[0.06] transition-colors"
                    style="color: var(--glass-text);"
                    @click="selected = '{{ $option['value'] ?? $option }}'; selectedLabel = '{{ $option['label'] ?? $option }}'; open = false"
                >{{ $option['label'] ?? $option }}</button>
            @endforeach
        @endif
    </div>
</div>
