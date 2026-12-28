@props([
    'steps' => [],
    'current' => 1,
    'orientation' => 'horizontal',
    'color' => 'cyan',
])

@php
    $isHorizontal = $orientation === 'horizontal';
    $currentIndex = max(0, (int) $current);
@endphp

<ol
    {{ $attributes->class([$isHorizontal ? 'flex items-start w-full' : 'flex flex-col space-y-4']) }}
>
    @foreach($steps as $index => $step)
        @php
            $label = is_array($step) ? ($step['label'] ?? '') : $step;
            $description = is_array($step) ? ($step['description'] ?? null) : null;
            $isCompleted = $index < $currentIndex;
            $isCurrent = $index === $currentIndex;
            $isLast = $index === count($steps) - 1;
        @endphp

        <li class="relative flex {{ $isHorizontal ? 'flex-1 flex-col items-center' : 'items-start gap-3.5' }}">
            @if(! $isLast)
                <div
                    aria-hidden="true"
                    class="absolute {{ $isHorizontal ? 'top-4 left-1/2 w-full h-0.5' : 'top-9 left-4 w-0.5 bottom-[-1rem]' }}"
                    style="background: {{ $isCompleted ? 'var(--glass-' . $color . '-text)' : 'var(--glass-border)' }}; opacity: {{ $isCompleted ? '0.7' : '1' }};"
                ></div>
            @endif

            <div
                class="relative z-10 flex size-8 flex-shrink-0 items-center justify-center rounded-full glass-surface text-xs font-semibold transition-all"
                @if($isCurrent) aria-current="step" @endif
                style="{{ $isCompleted
                    ? "background: var(--glass-{$color}-bg); color: var(--glass-{$color}-text); border-color: var(--glass-{$color}-text);"
                    : ($isCurrent
                        ? "background: var(--glass-bg-strong); color: var(--glass-text); border-color: var(--glass-{$color}-text); box-shadow: 0 0 12px var(--glass-{$color}-glow);"
                        : 'color: var(--glass-text-faint);') }}"
            >
                @if($isCompleted)
                    <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" /></svg>
                @else
                    {{ $index + 1 }}
                @endif
            </div>

            <div class="{{ $isHorizontal ? 'mt-2 text-center px-1' : 'pt-0.5' }}">
                <p class="text-xs font-semibold" style="color: {{ ($isCompleted || $isCurrent) ? 'var(--glass-text)' : 'var(--glass-text-muted)' }};">
                    {{ $label }}
                </p>
                @if($description)
                    <p class="text-[11px] mt-0.5" style="color: var(--glass-text-faint);">{{ $description }}</p>
                @endif
            </div>
        </li>
    @endforeach
</ol>
