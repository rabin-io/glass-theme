@props([
    'label' => null,
    'type' => 'text',
    'placeholder' => '',
    'error' => null,
])

<div {{ $attributes->only('class') }}>
    @if($label)
        <label class="block text-sm font-medium mb-2" style="color: var(--glass-text-muted);">{{ $label }}</label>
    @endif
    <input
        type="{{ $type }}"
        placeholder="{{ $placeholder }}"
        {{ $attributes->except('class')->merge(['class' => 'glass-input w-full rounded-xl px-4 py-2.5 text-sm']) }}
        style="color: var(--glass-text);"
    />
    @if($error)
        <p class="mt-1.5 text-xs" style="color: var(--glass-rose-text);">{{ $error }}</p>
    @endif
</div>
