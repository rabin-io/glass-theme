@props([
    'color' => 'default',
    'size' => 'md',
    'active' => false,
    'removable' => false,
])

@php
    $sizeClasses = match($size) {
        'sm' => 'px-2.5 py-1 text-xs gap-1',
        default => 'px-3.5 py-1.5 text-sm gap-1.5',
    };

    $hasSemanticColor = in_array($color, ['cyan', 'blue', 'purple', 'emerald', 'amber', 'rose'], true);

    if ($hasSemanticColor) {
        $bgStyle = $active ? "var(--glass-{$color}-bg)" : "var(--glass-bg-subtle)";
        $textStyle = "var(--glass-{$color}-text)";
        $borderStyle = $active ? "var(--glass-{$color}-text)" : "var(--glass-{$color}-bg)";
    } else {
        $bgStyle = $active ? 'var(--glass-bg-strong)' : 'var(--glass-bg-subtle)';
        $textStyle = $active ? 'var(--glass-text)' : 'var(--glass-text-muted)';
        $borderStyle = $active ? 'var(--glass-border-strong)' : 'var(--glass-border)';
    }
@endphp

<span
    @if($removable) x-data="{ visible: true }" x-show="visible" x-transition.opacity @endif
    {{ $attributes->class(['inline-flex items-center font-medium rounded-full glass-badge transition-all', $sizeClasses]) }}
    style="background: {{ $bgStyle }}; color: {{ $textStyle }}; border-color: {{ $borderStyle }};"
>
    @if(isset($icon))
        <span class="flex-shrink-0">{{ $icon }}</span>
    @endif
    <span>{{ $slot }}</span>
    @if($removable)
        <button
            type="button"
            aria-label="Remove"
            @click="visible = false; $dispatch('glass-chip-removed')"
            class="ml-0.5 flex size-4 items-center justify-center rounded-full glass-hover transition-colors"
            style="color: currentColor;"
        >
            <svg class="size-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" /></svg>
        </button>
    @endif
</span>
