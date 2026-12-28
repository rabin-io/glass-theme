@props([
    'value' => 0,
    'max' => 5,
    'readonly' => false,
    'size' => 'md',
    'color' => 'amber',
    'name' => null,
    'showValue' => false,
])

@php
    $iconSize = match($size) {
        'sm' => 'size-4',
        'lg' => 'size-7',
        default => 'size-5',
    };
@endphp

<div
    {{ $attributes->class(['inline-flex items-center gap-1.5']) }}
    x-data="{ rating: {{ (float) $value }}, hover: 0 }"
    role="group"
    aria-label="Rating"
>
    @if($name)
        <input type="hidden" name="{{ $name }}" :value="rating" />
    @endif

    <div class="inline-flex items-center gap-1 glass-surface-subtle rounded-full px-2.5 py-1.5">
        @for($i = 1; $i <= $max; $i++)
            <button
                type="button"
                @if($readonly) disabled @endif
                aria-label="Rate {{ $i }} out of {{ $max }}"
                @if(! $readonly)
                    @mouseenter="hover = {{ $i }}"
                    @mouseleave="hover = 0"
                    @click="rating = {{ $i }}; $dispatch('glass-rating-change', { value: {{ $i }} })"
                @endif
                class="transition-transform {{ $readonly ? 'cursor-default' : 'cursor-pointer hover:scale-115' }}"
            >
                <svg
                    class="{{ $iconSize }} transition-colors"
                    viewBox="0 0 24 24"
                    :fill="(hover || rating) >= {{ $i }} ? 'currentColor' : 'none'"
                    stroke="currentColor"
                    stroke-width="1.75"
                    :style="(hover || rating) >= {{ $i }} ? 'color: var(--glass-{{ $color }}-text); filter: drop-shadow(0 0 6px var(--glass-{{ $color }}-glow));' : 'color: var(--glass-text-faint);'"
                    aria-hidden="true"
                >
                    <path stroke-linecap="round" stroke-linejoin="round" d="M11.48 3.499a.562.562 0 0 1 1.04 0l2.125 5.111a.563.563 0 0 0 .475.345l5.518.442c.499.04.701.663.321.988l-4.204 3.602a.563.563 0 0 0-.182.557l1.285 5.385a.562.562 0 0 1-.84.61l-4.725-2.885a.562.562 0 0 0-.586 0L6.982 20.54a.562.562 0 0 1-.84-.61l1.285-5.386a.562.562 0 0 0-.182-.557l-4.204-3.602a.562.562 0 0 1 .321-.988l5.518-.442a.563.563 0 0 0 .475-.345L11.48 3.5Z" />
                </svg>
            </button>
        @endfor
    </div>

    @if($showValue)
        <span class="text-xs font-medium tabular-nums" style="color: var(--glass-text-muted);" x-text="`${rating} / {{ $max }}`"></span>
    @endif
</div>
