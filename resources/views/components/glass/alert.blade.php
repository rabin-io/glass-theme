@props([
    'variant' => 'info',
    'title' => null,
    'dismissible' => false,
])

@php
    $color = match($variant) {
        'success' => 'emerald',
        'warning' => 'amber',
        'error', 'danger' => 'rose',
        default => 'blue',
    };
    $role = in_array($variant, ['error', 'danger', 'warning'], true) ? 'alert' : 'status';
@endphp

<div
    role="{{ $role }}"
    @if($dismissible) x-data="{ open: true }" x-show="open" x-transition.opacity @endif
    {{ $attributes->class(['glass-surface glass-highlight relative flex items-start gap-3 rounded-2xl p-4 overflow-hidden']) }}
    style="border-color: var(--glass-{{ $color }}-bg); background: linear-gradient(135deg, var(--glass-{{ $color }}-bg), transparent 70%), var(--glass-surface-bg);"
>
    <div class="flex-shrink-0 mt-0.5 rounded-lg p-1.5" style="background: var(--glass-{{ $color }}-bg); color: var(--glass-{{ $color }}-text);">
        @if(isset($icon))
            {{ $icon }}
        @elseif($variant === 'success')
            <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" /></svg>
        @elseif($variant === 'warning')
            <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126ZM12 15.75h.007v.008H12v-.008Z" /></svg>
        @elseif($variant === 'error' || $variant === 'danger')
            <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9 3.75h.008v.008H12v-.008Z" /></svg>
        @else
            <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="m11.25 11.25.041-.02a.75.75 0 0 1 1.063.852l-.708 2.836a.75.75 0 0 0 1.063.853l.041-.021M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9-3.75h.008v.008H12V8.25Z" /></svg>
        @endif
    </div>

    <div class="flex-1 min-w-0">
        @if($title)
            <p class="text-sm font-semibold mb-0.5" style="color: var(--glass-text);">{{ $title }}</p>
        @endif
        <div class="text-sm leading-relaxed" style="color: var(--glass-text-muted);">{{ $slot }}</div>
    </div>

    @if($dismissible)
        <button
            type="button"
            aria-label="Dismiss alert"
            @click="open = false"
            class="flex-shrink-0 p-1 rounded-lg glass-hover"
            style="color: var(--glass-text-faint);"
        >
            <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" /></svg>
        </button>
    @endif
</div>
