@props([
    'symbol' => 'AAPL',
    'price' => '0.00',
    'change' => '+0.00',
    'changePercent' => '+0.00%',
    'sparkline' => [],
])

@php
    $isPositive = !str_starts_with($change, '-');
    $color = $isPositive ? 'emerald' : 'rose';
@endphp

<x-glass.card class="p-5">
    <div class="flex items-start justify-between">
        <div>
            <p class="text-xs font-semibold uppercase tracking-wider" style="color: var(--glass-text-muted);">{{ $symbol }}</p>
            <p class="text-2xl font-semibold mt-1 tracking-tight" style="color: var(--glass-text);">${{ $price }}</p>
        </div>
        <x-glass.trend-badge :value="$changePercent" :direction="$isPositive ? 'up' : 'down'" />
    </div>

    @if(count($sparkline) > 0)
        <x-glass.sparkline :data="$sparkline" :color="$color" :id="'stock-' . strtolower($symbol)" class="mt-3" />
    @endif

    <div class="mt-3 pt-3 flex items-center justify-between" style="border-top: 1px solid var(--glass-border-subtle);">
        <span class="text-xs" style="color: var(--glass-text-faint);">Change</span>
        <span class="text-xs font-medium" style="color: var(--glass-{{ $color }}-text);">{{ $change }}</span>
    </div>
</x-glass.card>
