@props([
    'items' => [],
])

<nav aria-label="Breadcrumb" {{ $attributes->class(['inline-flex items-center glass-surface glass-highlight rounded-full px-4 py-2']) }}>
    <ol class="flex items-center gap-1.5 text-sm flex-wrap">
        @foreach($items as $index => $item)
            @php
                $isLast = $index === count($items) - 1;
                $label = is_array($item) ? ($item['label'] ?? '') : $item;
                $href = is_array($item) ? ($item['href'] ?? null) : null;
            @endphp
            <li class="inline-flex items-center gap-1.5">
                @if($index > 0)
                    <svg class="size-3.5 flex-shrink-0" style="color: var(--glass-text-faint);" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5" />
                    </svg>
                @endif

                @if($isLast || ! $href)
                    <span
                        class="font-medium"
                        @if($isLast) aria-current="page" @endif
                        style="color: {{ $isLast ? 'var(--glass-text)' : 'var(--glass-text-muted)' }};"
                    >{{ $label }}</span>
                @else
                    <a
                        href="{{ $href }}"
                        class="rounded-md px-1.5 py-0.5 glass-hover transition-colors"
                        style="color: var(--glass-text-muted);"
                    >{{ $label }}</a>
                @endif
            </li>
        @endforeach
    </ol>
</nav>
