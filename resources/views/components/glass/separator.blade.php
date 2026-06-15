@props([
    'orientation' => 'horizontal',
    'color' => null,
])

@if($orientation === 'vertical')
    <div
        {{ $attributes->class(['w-px self-stretch glass-separator-vertical']) }}
        @if($color) style="background: linear-gradient(180deg, transparent, var(--glass-{{ $color }}-glow), transparent);" @endif
    ></div>
@else
    <div
        {{ $attributes->class(['h-px w-full glass-separator']) }}
        @if($color) style="background: linear-gradient(90deg, transparent, var(--glass-{{ $color }}-glow), transparent);" @endif
    ></div>
@endif
