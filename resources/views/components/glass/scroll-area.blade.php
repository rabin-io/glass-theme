@props([
    'orientation' => 'vertical',
    'maxHeight' => '300px',
])

<div
    {{ $attributes->class(['glass-scrollbar relative', 'overflow-y-auto' => $orientation === 'vertical', 'overflow-x-auto' => $orientation === 'horizontal']) }}
    @if($orientation === 'vertical') style="max-height: {{ $maxHeight }};" @endif
>
    {{ $slot }}
</div>
