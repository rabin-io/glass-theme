@props([
    'shape' => 'rectangle',
    'width' => null,
    'height' => null,
])

@php
    $shapeClasses = match($shape) {
        'circle' => 'rounded-full',
        'text' => 'rounded-md h-4',
        default => 'rounded-xl',
    };

    $defaultSize = match($shape) {
        'circle' => 'size-10',
        'text' => 'w-full',
        default => 'w-full h-24',
    };
@endphp

<div
    {{ $attributes->class(['glass-surface glass-skeleton-pulse', $shapeClasses, $defaultSize => !$width && !$height]) }}
    @if($width || $height)
        style="{{ $width ? 'width: ' . $width . ';' : '' }}{{ $height ? 'height: ' . $height . ';' : '' }}"
    @endif
></div>
