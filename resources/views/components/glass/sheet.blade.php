@props([
    'position' => 'right',
    'title' => null,
])

@php
    $positionClasses = match($position) {
        'left' => 'inset-y-0 left-0',
        'top' => 'inset-x-0 top-0',
        'bottom' => 'inset-x-0 bottom-0',
        default => 'inset-y-0 right-0',
    };

    $sizeClasses = match($position) {
        'left', 'right' => 'w-full max-w-md h-full',
        'top', 'bottom' => 'w-full max-h-96',
    };

    $enterFrom = match($position) {
        'left' => '-translate-x-full',
        'top' => '-translate-y-full',
        'bottom' => 'translate-y-full',
        default => 'translate-x-full',
    };
@endphp

<div {{ $attributes }} x-data="{ open: false }">
    <div @click="open = true">
        {{ $trigger ?? '' }}
    </div>

    <template x-teleport="body">
        <div x-show="open" x-cloak class="fixed inset-0 z-50" @keydown.escape.window="open = false">
            <div class="glass-backdrop fixed inset-0" @click="open = false"
                 x-show="open"
                 x-transition:enter="transition ease-out duration-300"
                 x-transition:enter-start="opacity-0"
                 x-transition:enter-end="opacity-100"
                 x-transition:leave="transition ease-in duration-200"
                 x-transition:leave-start="opacity-100"
                 x-transition:leave-end="opacity-0"
            ></div>

            <div class="glass-surface-strong fixed {{ $positionClasses }} {{ $sizeClasses }} overflow-y-auto glass-scrollbar"
                 x-show="open"
                 x-transition:enter="transition ease-out duration-300"
                 x-transition:enter-start="{{ $enterFrom }}"
                 x-transition:enter-end="translate-x-0 translate-y-0"
                 x-transition:leave="transition ease-in duration-200"
                 x-transition:leave-start="translate-x-0 translate-y-0"
                 x-transition:leave-end="{{ $enterFrom }}"
            >
                @if($title)
                    <div class="p-6 flex items-center justify-between">
                        <h3 class="text-lg font-semibold" style="color: var(--glass-text);">{{ $title }}</h3>
                        <button type="button" aria-label="Close panel" @click="open = false" class="p-1 rounded-lg glass-hover transition-colors" style="color: var(--glass-text-muted);">
                            <svg class="size-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" /></svg>
                        </button>
                    </div>
                    <x-glass.separator />
                @endif
                <div class="p-6">
                    {{ $slot }}
                </div>
            </div>
        </div>
    </template>
</div>
