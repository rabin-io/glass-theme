@props([
    'orientation' => 'horizontal',
    'glassIntensity' => 'medium',
])

@php
    $blur = match($glassIntensity) {
        'low' => '16px',
        'high' => '40px',
        default => '24px',
    };
@endphp

<div
    {{ $attributes->class(['inline-flex', 'flex-col' => $orientation === 'vertical']) }}
    x-data="{
        mouseX: 0,
        mouseY: 0,
        handleMouseMove(e) {
            const rect = this.$el.getBoundingClientRect();
            this.mouseX = e.clientX - rect.left;
            this.mouseY = e.clientY - rect.top;
        },
        getScale(el) {
            const rect = el.getBoundingClientRect();
            const parentRect = this.$el.getBoundingClientRect();
            const center = {{ $orientation === 'horizontal' ? 'rect.left - parentRect.left + rect.width / 2' : 'rect.top - parentRect.top + rect.height / 2' }};
            const mouse = {{ $orientation === 'horizontal' ? 'this.mouseX' : 'this.mouseY' }};
            const dist = Math.abs(center - mouse);
            const maxDist = 120;
            const scale = Math.max(1, 1.5 - (dist / maxDist) * 0.5);
            return `transform: scale(${scale});`;
        }
    }"
    @mousemove="handleMouseMove($event)"
    @mouseleave="mouseX = -1000; mouseY = -1000"
>
    <div
        class="glass-surface rounded-2xl p-2 inline-flex items-end gap-1"
        style="backdrop-filter: blur({{ $blur }}); -webkit-backdrop-filter: blur({{ $blur }});"
        :class="'{{ $orientation === 'vertical' ? 'flex-col' : '' }}'"
    >
        {{ $slot }}
    </div>
</div>
