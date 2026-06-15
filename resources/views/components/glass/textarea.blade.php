@props([
    'label' => null,
    'placeholder' => '',
    'maxlength' => null,
    'rows' => 4,
])

<div {{ $attributes->only('class') }} x-data="{ count: 0 }">
    @if($label)
        <div class="flex items-center justify-between mb-2">
            <label class="text-sm font-medium" style="color: var(--glass-text-muted);">{{ $label }}</label>
            @if($maxlength)
                <span class="text-xs" style="color: var(--glass-text-faint);" x-text="count + '/{{ $maxlength }}'"></span>
            @endif
        </div>
    @endif
    <textarea
        placeholder="{{ $placeholder }}"
        rows="{{ $rows }}"
        @if($maxlength) maxlength="{{ $maxlength }}" @endif
        x-on:input="count = $el.value.length"
        {{ $attributes->except('class')->merge(['class' => 'glass-input w-full rounded-xl px-4 py-3 text-sm resize-y']) }}
        style="color: var(--glass-text);"
    ></textarea>
</div>
