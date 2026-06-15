@props([
    'title' => '',
    'description' => null,
])

<div
    {{ $attributes }}
    x-data="{ open: false }"
    @glass-dialog-open.window="if ($event.detail === $el.id) open = true"
>
    <div @click="open = true">
        {{ $trigger ?? '' }}
    </div>

    <template x-teleport="body">
        <div x-show="open" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4" @keydown.escape.window="open = false">
            <div class="glass-backdrop fixed inset-0" @click="open = false"
                 x-show="open"
                 x-transition:enter="transition ease-out duration-200"
                 x-transition:enter-start="opacity-0"
                 x-transition:enter-end="opacity-100"
                 x-transition:leave="transition ease-in duration-150"
                 x-transition:leave-start="opacity-100"
                 x-transition:leave-end="opacity-0"
            ></div>

            <div class="glass-surface-strong glass-highlight rounded-2xl w-full max-w-md relative z-10 overflow-hidden"
                 x-show="open"
                 x-transition:enter="transition ease-out duration-200"
                 x-transition:enter-start="opacity-0 scale-95"
                 x-transition:enter-end="opacity-100 scale-100"
                 x-transition:leave="transition ease-in duration-150"
                 x-transition:leave-start="opacity-100 scale-100"
                 x-transition:leave-end="opacity-0 scale-95"
            >
                <div class="p-6">
                    <h3 class="text-lg font-semibold" style="color: var(--glass-text);">{{ $title }}</h3>
                    @if($description)
                        <p class="mt-1.5 text-sm" style="color: var(--glass-text-muted);">{{ $description }}</p>
                    @endif
                </div>
                <x-glass.separator />
                <div class="p-6">
                    {{ $slot }}
                </div>
                @if(isset($footer))
                    <x-glass.separator />
                    <div class="p-4 flex items-center justify-end gap-3">
                        {{ $footer }}
                    </div>
                @endif
            </div>
        </div>
    </template>
</div>
