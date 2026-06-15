@props([
    'data',
    'color' => 'cyan',
    'id',
])

<div
    {{ $attributes->class(['h-10']) }}
    x-data="{
        data: @js($data),
        path: '',
        fill: '',
        init() {
            const max = Math.max(...this.data);
            const pts = this.data.map((v, i) => [
                (i / (this.data.length - 1)) * 200,
                40 - (v / max) * 35
            ]);
            this.path = 'M' + pts.map(p => p.join(',')).join(' L');
            this.fill = this.path + ' L200,40 L0,40 Z';
        }
    }"
>
    <svg class="w-full h-full" viewBox="0 0 200 40" preserveAspectRatio="none">
        <defs>
            <linearGradient id="{{ $id }}" x1="0" y1="0" x2="0" y2="1">
                <stop offset="0%" stop-color="var(--glass-{{ $color }}-glow)" />
                <stop offset="100%" stop-color="transparent" />
            </linearGradient>
        </defs>
        <path
            :d="path"
            stroke="var(--glass-{{ $color }}-text)"
            stroke-width="2"
            fill="none"
            style="filter: drop-shadow(0 0 4px var(--glass-{{ $color }}-glow));"
        />
        <path :d="fill" fill="url(#{{ $id }})" opacity="0.3" />
    </svg>
</div>
