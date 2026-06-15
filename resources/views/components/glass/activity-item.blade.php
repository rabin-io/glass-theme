@props([
    'color' => 'cyan',
    'title',
    'detail' => null,
    'time',
])

<div {{ $attributes->class(['flex items-start gap-3']) }}>
    <x-glass.badge :color="$color" size="sm" class="mt-0.5 flex-shrink-0">
        {{ $icon }}
    </x-glass.badge>
    <div class="flex-1 min-w-0">
        <p class="text-sm font-medium" style="color: var(--glass-text-muted);">{{ $title }}</p>
        @if($detail)
            <p class="text-xs mt-0.5" style="color: var(--glass-text-faint);">{{ $detail }}</p>
        @endif
    </div>
    <span class="text-xs whitespace-nowrap flex-shrink-0" style="color: var(--glass-text-faint);">{{ $time }}</span>
</div>
