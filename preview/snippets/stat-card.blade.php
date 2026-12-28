<x-glass.stat-card
    title="Monthly Revenue"
    value="$48,920"
    trend="+12.4%"
    trendDirection="up"
    color="emerald"
    :sparkline="[22, 28, 25, 34, 39, 44, 52]"
    sparklineId="stat-spark"
>
    <x-slot:icon>
        <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 18 9 11.25l4.306 4.306a11.95 11.95 0 0 1 5.814-5.518l2.74-1.22" /></svg>
    </x-slot:icon>
</x-glass.stat-card>
