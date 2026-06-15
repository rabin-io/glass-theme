@props([
    'title',
    'value',
    'trend',
    'trendDirection' => 'up',
    'color' => 'cyan',
    'sparkline' => [],
    'sparklineId' => 'sparkline-' . uniqid(),
])

<x-glass.card :glow="true" :color="$color" class="p-5 group">
    <div class="flex items-center justify-between">
        <x-glass.badge :color="$color">
            {{ $icon }}
        </x-glass.badge>
        <x-glass.trend-badge :value="$trend" :direction="$trendDirection" />
    </div>
    <div class="mt-4">
        <p class="text-sm" style="color: var(--glass-text-muted);">{{ $title }}</p>
        <p class="mt-1 text-2xl font-semibold tracking-tight" style="color: var(--glass-text);">{{ $value }}</p>
    </div>
    @if(count($sparkline) > 0)
        <x-glass.sparkline :data="$sparkline" :color="$color" :id="$sparklineId" class="mt-4" />
    @endif
</x-glass.card>
