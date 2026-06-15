@props([
    'timezone' => null,
    'format' => 24,
])

@php
    $timezoneJs = $timezone ? "'{$timezone}'" : 'null';
    $hour12 = $format === 12 ? 'true' : 'false';
@endphp

<x-glass.card {{ $attributes->merge(['class' => 'p-5']) }}
    x-data="{
        time: '',
        date: '',
        tz: {{ $timezoneJs }},
        tick() {
            const now = new Date();
            const opts = this.tz ? { timeZone: this.tz } : {};
            const timeOpts = { ...opts, hour: '2-digit', minute: '2-digit', second: '2-digit', hour12: {{ $hour12 }} };
            const dateOpts = { ...opts, weekday: 'long', month: 'long', day: 'numeric' };
            this.time = now.toLocaleTimeString([], timeOpts);
            this.date = now.toLocaleDateString([], dateOpts);
        },
        init() {
            this.tick();
            setInterval(() => this.tick(), 1000);
        }
    }"
>
    <div class="text-center">
        <p class="text-3xl font-light tracking-wider tabular-nums" style="color: var(--glass-text); text-shadow: 0 0 20px var(--glass-cyan-glow);" x-text="time"></p>
        <p class="text-sm mt-2" style="color: var(--glass-text-muted);" x-text="date"></p>
        @if($timezone)
            <p class="text-xs mt-1" style="color: var(--glass-text-faint);">{{ $timezone }}</p>
        @endif
    </div>
</x-glass.card>
