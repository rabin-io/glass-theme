@props([
    'title' => 'Are you sure?',
    'description' => '',
    'confirmLabel' => 'Confirm',
    'cancelLabel' => 'Cancel',
    'destructive' => false,
])

@php
    $confirmColor = $destructive ? 'rose' : 'cyan';
@endphp

<div
    {{ $attributes }}
    x-data="{ open: false }"
>
    <div @click="open = true">
        {{ $trigger ?? '' }}
    </div>

    <template x-teleport="body">
        <div x-show="open" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4" @keydown.escape.window="open = false">
            <div class="glass-backdrop fixed inset-0"
                 x-show="open"
                 x-transition:enter="transition ease-out duration-200"
                 x-transition:enter-start="opacity-0"
                 x-transition:enter-end="opacity-100"
                 x-transition:leave="transition ease-in duration-150"
                 x-transition:leave-start="opacity-100"
                 x-transition:leave-end="opacity-0"
            ></div>

            <div class="glass-surface-strong glass-highlight rounded-2xl w-full max-w-sm relative z-10 p-6"
                 x-show="open"
                 x-transition:enter="transition ease-out duration-200"
                 x-transition:enter-start="opacity-0 scale-95"
                 x-transition:enter-end="opacity-100 scale-100"
                 x-transition:leave="transition ease-in duration-150"
                 x-transition:leave-start="opacity-100 scale-100"
                 x-transition:leave-end="opacity-0 scale-95"
            >
                <h3 class="text-lg font-semibold" style="color: var(--glass-text);">{{ $title }}</h3>
                <p class="mt-2 text-sm" style="color: var(--glass-text-muted);">{{ $description }}</p>

                <div class="flex items-center justify-end gap-3 mt-6">
                    <x-glass.button variant="ghost" @click="open = false">{{ $cancelLabel }}</x-glass.button>
                    <x-glass.button
                        variant="{{ $destructive ? 'destructive' : 'primary' }}"
                        glow
                        :color="$confirmColor"
                        @click="open = false; $dispatch('glass-alert-confirm')"
                    >{{ $confirmLabel }}</x-glass.button>
                </div>
            </div>
        </div>
    </template>
</div>
