@props([
    'sticky' => false,
    'floating' => true,
])

@php
    $positionClasses = $sticky ? 'sticky top-4 z-40' : 'relative';
    $shapeClasses = $floating ? 'rounded-2xl px-5 py-3' : 'px-6 py-3.5 border-x-0 border-t-0 rounded-none';
@endphp

<header {{ $attributes->class(['glass-surface-strong glass-highlight flex items-center justify-between gap-4', $positionClasses, $shapeClasses]) }}>
    @if(isset($brand))
        <div class="flex items-center gap-2.5 flex-shrink-0" style="color: var(--glass-text);">
            {{ $brand }}
        </div>
    @endif

    @if(isset($links))
        <nav aria-label="Primary" class="flex items-center gap-1 flex-wrap">
            {{ $links }}
        </nav>
    @elseif(trim($slot) !== '')
        <nav aria-label="Primary" class="flex items-center gap-1 flex-wrap">
            {{ $slot }}
        </nav>
    @endif

    @if(isset($actions))
        <div class="flex items-center gap-2 flex-shrink-0">
            {{ $actions }}
        </div>
    @endif
</header>
