@props([
    'color' => 'cyan',
])

<div
    {{ $attributes->class(['relative overflow-hidden']) }}
    x-data="{
        ripples: [],
        addRipple(e) {
            const rect = this.$el.getBoundingClientRect();
            const size = Math.max(rect.width, rect.height);
            this.ripples.push({
                x: e.clientX - rect.left - size / 2,
                y: e.clientY - rect.top - size / 2,
                size,
                id: Date.now()
            });
            setTimeout(() => this.ripples.shift(), 600);
        }
    }"
    @click="addRipple($event)"
>
    {{ $slot }}
    <template x-for="ripple in ripples" :key="ripple.id">
        <span
            class="glass-ripple-circle absolute"
            :style="`left: ${ripple.x}px; top: ${ripple.y}px; width: ${ripple.size}px; height: ${ripple.size}px; background: var(--glass-{{ $color }}-glow);`"
        ></span>
    </template>
</div>
