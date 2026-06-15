@props([
    'orientation' => 'vertical',
    'items' => [],
])

@php
    $statusColors = [
        'completed' => 'emerald',
        'active' => 'cyan',
        'pending' => 'blue',
    ];
@endphp

@if($orientation === 'vertical')
    <div {{ $attributes->class(['relative']) }}>
        <div class="absolute left-4 top-0 bottom-0 w-px glass-separator-vertical"></div>
        <div class="space-y-6">
            @foreach($items as $item)
                @php $color = $statusColors[$item['status'] ?? 'pending'] ?? 'blue'; @endphp
                <div class="relative flex gap-4 pl-0">
                    <div class="relative z-10 flex-shrink-0 size-8 rounded-full flex items-center justify-center glass-surface"
                         style="border: 2px solid var(--glass-{{ $color }}-text); box-shadow: 0 0 10px var(--glass-{{ $color }}-glow);">
                        @if(($item['status'] ?? '') === 'completed')
                            <svg class="size-4" style="color: var(--glass-{{ $color }}-text);" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" /></svg>
                        @elseif(($item['status'] ?? '') === 'active')
                            <span class="size-2.5 rounded-full" style="background: var(--glass-{{ $color }}-text); box-shadow: 0 0 8px var(--glass-{{ $color }}-glow);"></span>
                        @else
                            <span class="size-2 rounded-full" style="background: var(--glass-border);"></span>
                        @endif
                    </div>
                    <div class="pb-1">
                        <p class="text-sm font-medium" style="color: var(--glass-text);">{{ $item['title'] }}</p>
                        @if(isset($item['subtitle']))
                            <p class="text-xs mt-0.5" style="color: var(--glass-text-faint);">{{ $item['subtitle'] }}</p>
                        @endif
                        @if(isset($item['description']))
                            <p class="text-sm mt-2" style="color: var(--glass-text-muted);">{{ $item['description'] }}</p>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
    </div>
@else
    <div {{ $attributes->class(['relative']) }}>
        <div class="absolute left-0 right-0 top-4 h-px glass-separator"></div>
        <div class="flex gap-8 overflow-x-auto glass-scrollbar pb-4">
            @foreach($items as $item)
                @php $color = $statusColors[$item['status'] ?? 'pending'] ?? 'blue'; @endphp
                <div class="flex flex-col items-center text-center min-w-[120px]">
                    <div class="relative z-10 size-8 rounded-full flex items-center justify-center glass-surface mb-3"
                         style="border: 2px solid var(--glass-{{ $color }}-text); box-shadow: 0 0 10px var(--glass-{{ $color }}-glow);">
                        @if(($item['status'] ?? '') === 'completed')
                            <svg class="size-4" style="color: var(--glass-{{ $color }}-text);" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" /></svg>
                        @elseif(($item['status'] ?? '') === 'active')
                            <span class="size-2.5 rounded-full" style="background: var(--glass-{{ $color }}-text); box-shadow: 0 0 8px var(--glass-{{ $color }}-glow);"></span>
                        @else
                            <span class="size-2 rounded-full" style="background: var(--glass-border);"></span>
                        @endif
                    </div>
                    <p class="text-sm font-medium" style="color: var(--glass-text);">{{ $item['title'] }}</p>
                    @if(isset($item['subtitle']))
                        <p class="text-xs mt-0.5" style="color: var(--glass-text-faint);">{{ $item['subtitle'] }}</p>
                    @endif
                </div>
            @endforeach
        </div>
    </div>
@endif
