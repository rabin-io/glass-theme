@props([
    'color' => 'cyan',
])

<div
    {{ $attributes->class(['relative']) }}
    x-data="{
        rotateX: 0,
        rotateY: 0,
        glowX: 50,
        glowY: 50,
        handleMove(e) {
            const rect = this.$el.getBoundingClientRect();
            const x = (e.clientX - rect.left) / rect.width;
            const y = (e.clientY - rect.top) / rect.height;
            this.rotateX = (y - 0.5) * -15;
            this.rotateY = (x - 0.5) * 15;
            this.glowX = x * 100;
            this.glowY = y * 100;
        },
        handleLeave() {
            this.rotateX = 0;
            this.rotateY = 0;
            this.glowX = 50;
            this.glowY = 50;
        }
    }"
    @mousemove="handleMove($event)"
    @mouseleave="handleLeave()"
    style="perspective: 800px;"
>
    <div
        class="glass-surface glass-highlight rounded-2xl overflow-hidden transition-transform duration-200 ease-out"
        :style="`transform: rotateX(${rotateX}deg) rotateY(${rotateY}deg);`"
    >
        <div
            class="absolute inset-0 pointer-events-none opacity-0 transition-opacity duration-200 rounded-2xl"
            :style="`opacity: 0.15; background: radial-gradient(circle at ${glowX}% ${glowY}%, var(--glass-{{ $color }}-text), transparent 60%);`"
        ></div>
        <div class="relative z-10">
            {{ $slot }}
        </div>
    </div>
</div>
