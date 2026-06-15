@props([
    'status',
    'color' => 'emerald',
])

<span
    {{ $attributes->class(['inline-flex items-center gap-1.5 rounded-full glass-badge px-2.5 py-1 text-xs font-medium']) }}
    style="background: var(--glass-{{ $color }}-bg); color: var(--glass-{{ $color }}-text);"
>
    <span class="size-1.5 rounded-full" style="background: var(--glass-{{ $color }}-text);"></span>
    {{ $status }}
</span>
