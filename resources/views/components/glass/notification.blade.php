@props([
    'type' => 'info',
    'title' => '',
    'message' => '',
    'autoDismiss' => true,
    'duration' => 5000,
])

@php
    $typeColor = match($type) {
        'success' => 'emerald',
        'error' => 'rose',
        'warning' => 'amber',
        default => 'blue',
    };
@endphp

<div
    {{ $attributes->class(['w-full max-w-sm']) }}
    x-data="{
        show: true,
        progress: 100,
        autoDismiss: {{ $autoDismiss ? 'true' : 'false' }},
        duration: {{ $duration }},
        init() {
            if (this.autoDismiss) {
                const start = performance.now();
                const tick = () => {
                    const elapsed = performance.now() - start;
                    this.progress = Math.max(0, 100 - (elapsed / this.duration) * 100);
                    if (this.progress > 0) requestAnimationFrame(tick);
                    else this.show = false;
                };
                requestAnimationFrame(tick);
            }
        }
    }"
    x-show="show"
    x-transition:enter="transition ease-out duration-200"
    x-transition:enter-start="opacity-0 translate-x-4"
    x-transition:enter-end="opacity-100 translate-x-0"
    x-transition:leave="transition ease-in duration-150"
    x-transition:leave-start="opacity-100 translate-x-0"
    x-transition:leave-end="opacity-0 translate-x-4"
>
    <div class="glass-surface-strong glass-highlight rounded-xl overflow-hidden">
        <div class="p-4 flex items-start gap-3">
            <x-glass.badge :color="$typeColor" size="sm" class="mt-0.5 flex-shrink-0">
                @if($type === 'success')
                    <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" /></svg>
                @elseif($type === 'error')
                    <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" /></svg>
                @elseif($type === 'warning')
                    <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126ZM12 15.75h.007v.008H12v-.008Z" /></svg>
                @else
                    <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="m11.25 11.25.041-.02a.75.75 0 0 1 1.063.852l-.708 2.836a.75.75 0 0 0 1.063.853l.041-.021M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9-3.75h.008v.008H12V8.25Z" /></svg>
                @endif
            </x-glass.badge>
            <div class="flex-1 min-w-0">
                <p class="text-sm font-medium" style="color: var(--glass-text);">{{ $title }}</p>
                <p class="text-xs mt-0.5" style="color: var(--glass-text-muted);">{{ $message }}</p>
            </div>
            <button type="button" aria-label="Dismiss notification" @click="show = false" class="p-1 rounded-lg glass-hover flex-shrink-0" style="color: var(--glass-text-faint);">
                <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" /></svg>
            </button>
        </div>
        @if($autoDismiss)
            <div class="h-0.5 w-full" style="background: var(--glass-bg-subtle);">
                <div class="h-full transition-none" :style="`width: ${progress}%; background: var(--glass-{{ $typeColor }}-text); box-shadow: 0 0 6px var(--glass-{{ $typeColor }}-glow);`"></div>
            </div>
        @endif
    </div>
</div>
