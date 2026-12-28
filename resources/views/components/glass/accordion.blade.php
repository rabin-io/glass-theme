@props([
    'items' => [],
    'exclusive' => false,
    'name' => null,
])

@php
    $groupName = $exclusive ? ($name ?? 'glass-accordion-' . uniqid()) : null;
@endphp

<div {{ $attributes->class(['space-y-2']) }}>
    @foreach($items as $item)
        <details
            class="glass-accordion-item glass-surface glass-highlight rounded-2xl overflow-hidden"
            @if($groupName) name="{{ $groupName }}" @endif
            @if(!empty($item['open'])) open @endif
        >
            <summary class="flex items-center justify-between gap-3 px-5 py-3.5 text-sm font-medium select-none glass-hover" style="color: var(--glass-text);">
                <span>{{ $item['title'] }}</span>
                <svg class="glass-accordion-chevron size-4 flex-shrink-0" style="color: var(--glass-text-muted);" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5" />
                </svg>
            </summary>
            <div class="px-5 pb-4 pt-1 text-sm leading-relaxed" style="color: var(--glass-text-muted); border-top: 1px solid var(--glass-border-subtle);">
                {{ $item['content'] }}
            </div>
        </details>
    @endforeach

    {{ $slot }}
</div>
