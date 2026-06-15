@props([
    'labels',
    'values',
    'title',
    'subtitle' => null,
])

@php
    $max = max($values);
@endphp

<x-glass.card class="p-6">
    <div class="flex items-center justify-between mb-6">
        <div>
            <h2 class="text-base font-semibold" style="color: var(--glass-text);">{{ $title }}</h2>
            @if($subtitle)
                <p class="mt-0.5 text-sm" style="color: var(--glass-text-faint);">{{ $subtitle }}</p>
            @endif
        </div>
        @if(isset($actions))
            <div class="flex gap-1.5">
                {{ $actions }}
            </div>
        @endif
    </div>

    <div
        class="flex items-end gap-2 h-48"
        x-data="{
            values: @js($values),
            labels: @js($labels),
            max: {{ $max }},
            formatValue(v) {
                return '$' + (v * 520).toLocaleString();
            }
        }"
    >
        @foreach($labels as $i => $label)
            <div class="flex-1 flex flex-col items-center gap-2">
                <div
                    class="w-full relative group/bar"
                    style="height: {{ ($values[$i] / $max) * 100 }}%;"
                >
                    <div
                        class="glass-bar w-full h-full transition-all duration-300 group-hover/bar:opacity-90"
                        style="background: linear-gradient(to top,
                            rgba(6, 182, 212, {{ 0.3 + ($values[$i] / $max) * 0.4 }}),
                            rgba(59, 130, 246, {{ 0.2 + ($values[$i] / $max) * 0.3 }}));"
                    ></div>
                    <div
                        class="absolute -top-7 left-1/2 -translate-x-1/2 glass-surface-strong rounded-md px-2 py-0.5 text-xs opacity-0 group-hover/bar:opacity-100 transition-opacity whitespace-nowrap"
                        style="color: var(--glass-text);"
                        x-text="formatValue(values[{{ $i }}])"
                    ></div>
                </div>
                <span class="text-[10px]" style="color: var(--glass-text-faint);">{{ $label }}</span>
            </div>
        @endforeach
    </div>
</x-glass.card>
