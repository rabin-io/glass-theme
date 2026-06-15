@props([
    'value',
    'direction' => 'up',
])

@php
    $color = $direction === 'up' ? 'emerald' : 'rose';
@endphp

<span
    {{ $attributes->class(['inline-flex items-center gap-1 rounded-lg glass-badge px-2.5 py-1 text-xs font-medium']) }}
    style="background: var(--glass-{{ $color }}-bg); color: var(--glass-{{ $color }}-text);"
>
    @if($direction === 'up')
        <svg class="size-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 19.5l15-15m0 0H8.25m11.25 0v11.25" /></svg>
    @else
        <svg class="size-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 4.5l-15 15m0 0h11.25M4.5 19.5V8.25" /></svg>
    @endif
    {{ $value }}
</span>
