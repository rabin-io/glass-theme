@props([
    'temperature' => 24,
    'condition' => 'Sunny',
    'location' => 'Tel Aviv',
    'high' => 28,
    'low' => 18,
])

<x-glass.card class="p-5">
    <div class="flex items-start justify-between">
        <div>
            <p class="text-xs font-medium uppercase tracking-wider" style="color: var(--glass-text-faint);">{{ $location }}</p>
            <p class="text-4xl font-light mt-1 tracking-tight" style="color: var(--glass-text);">{{ $temperature }}°</p>
            <p class="text-sm mt-1" style="color: var(--glass-text-muted);">{{ $condition }}</p>
        </div>
        <div class="flex-shrink-0">
            {{ $icon ?? '' }}
        </div>
    </div>
    <div class="flex items-center gap-3 mt-4 pt-3" style="border-top: 1px solid var(--glass-border-subtle);">
        <span class="text-xs" style="color: var(--glass-text-faint);">H: {{ $high }}°</span>
        <span class="text-xs" style="color: var(--glass-text-faint);">L: {{ $low }}°</span>
    </div>
</x-glass.card>
