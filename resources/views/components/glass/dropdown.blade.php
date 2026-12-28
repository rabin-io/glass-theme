@props([
    'align' => 'left',
    'position' => 'bottom',
    'items' => [],
])

@php
    $alignClass = match($align) {
        'right' => 'right-0',
        'center' => 'left-1/2 -translate-x-1/2',
        default => 'left-0',
    };

    $posClass = $position === 'top' ? 'bottom-full mb-2' : 'top-full mt-2';
@endphp

<div
    {{ $attributes->class(['relative inline-block']) }}
    x-data="{ open: false }"
    @click.outside="open = false"
    @keydown.escape.window="open = false"
>
    <div @click="open = !open">
        {{ $trigger }}
    </div>

    <div
        x-show="open"
        x-cloak
        role="menu"
        x-transition:enter="transition ease-out duration-150"
        x-transition:enter-start="opacity-0 scale-95"
        x-transition:enter-end="opacity-100 scale-100"
        x-transition:leave="transition ease-in duration-100"
        x-transition:leave-start="opacity-100 scale-100"
        x-transition:leave-end="opacity-0 scale-95"
        class="absolute {{ $posClass }} {{ $alignClass }} z-50 min-w-48 glass-surface-strong glass-highlight rounded-2xl p-1.5"
    >
        @foreach($items as $item)
            @if(!empty($item['separator']))
                <div class="glass-separator h-px my-1"></div>
            @elseif(!empty($item['href']))
                <a
                    href="{{ $item['href'] }}"
                    role="menuitem"
                    @click="open = false"
                    class="flex items-center justify-between gap-3 w-full px-3 py-2 text-sm rounded-xl glass-hover transition-colors"
                    style="color: {{ !empty($item['danger']) ? 'var(--glass-rose-text)' : 'var(--glass-text)' }};"
                >
                    <span>{{ $item['label'] }}</span>
                    @if(!empty($item['shortcut']))
                        <kbd class="text-[11px] font-mono" style="color: var(--glass-text-faint);">{{ $item['shortcut'] }}</kbd>
                    @endif
                </a>
            @else
                <button
                    type="button"
                    role="menuitem"
                    @click="open = false; $dispatch('glass-dropdown-select', { value: '{{ $item['value'] ?? $item['label'] }}' })"
                    class="flex items-center justify-between gap-3 w-full px-3 py-2 text-sm text-left rounded-xl glass-hover transition-colors"
                    style="color: {{ !empty($item['danger']) ? 'var(--glass-rose-text)' : 'var(--glass-text)' }};"
                >
                    <span>{{ $item['label'] }}</span>
                    @if(!empty($item['shortcut']))
                        <kbd class="text-[11px] font-mono" style="color: var(--glass-text-faint);">{{ $item['shortcut'] }}</kbd>
                    @endif
                </button>
            @endif
        @endforeach

        {{ $slot }}
    </div>
</div>
