@props([
    'slides' => [],
    'autoplay' => false,
    'interval' => 5000,
])

@php
    $count = count($slides);
@endphp

<div
    {{ $attributes->class(['relative']) }}
    x-data="{
        active: 0,
        total: {{ $count }},
        timer: null,
        init() {
            if ({{ $autoplay ? 'true' : 'false' }} && this.total > 1) {
                this.timer = setInterval(() => this.next(), {{ (int) $interval }});
            }
        },
        destroy() {
            if (this.timer) clearInterval(this.timer);
        },
        next() {
            if (this.total > 0) this.active = (this.active + 1) % this.total;
        },
        prev() {
            if (this.total > 0) this.active = (this.active - 1 + this.total) % this.total;
        }
    }"
    role="region"
    aria-roledescription="carousel"
>
    <div class="glass-surface glass-highlight rounded-2xl overflow-hidden relative">
        <div class="relative min-h-44">
            @foreach($slides as $index => $slide)
                @php $slideColor = $slide['color'] ?? 'cyan'; @endphp
                <div
                    x-show="active === {{ $index }}"
                    x-transition:enter="transition ease-out duration-300"
                    x-transition:enter-start="opacity-0 translate-x-4"
                    x-transition:enter-end="opacity-100 translate-x-0"
                    @if($index !== 0) x-cloak @endif
                    class="p-6 flex flex-col justify-between min-h-44"
                    style="background: radial-gradient(circle at 85% 20%, var(--glass-{{ $slideColor }}-bg), transparent 60%);"
                >
                    <div>
                        @if(!empty($slide['badge']))
                            <span class="inline-block text-xs font-medium px-2.5 py-1 rounded-full glass-badge mb-3" style="background: var(--glass-{{ $slideColor }}-bg); color: var(--glass-{{ $slideColor }}-text);">
                                {{ $slide['badge'] }}
                            </span>
                        @endif
                        <h3 class="text-lg font-semibold" style="color: var(--glass-text);">{{ $slide['title'] ?? '' }}</h3>
                        @if(!empty($slide['description']))
                            <p class="text-sm mt-1.5 leading-relaxed max-w-md" style="color: var(--glass-text-muted);">{{ $slide['description'] }}</p>
                        @endif
                    </div>
                </div>
            @endforeach
            {{ $slot }}
        </div>

        @if($count > 1)
            <div class="flex items-center justify-between px-4 py-3" style="border-top: 1px solid var(--glass-border-subtle);">
                <div class="flex items-center gap-1.5" role="tablist" aria-label="Slides">
                    @foreach($slides as $index => $slide)
                        <button
                            type="button"
                            aria-label="Go to slide {{ $index + 1 }}"
                            @click="active = {{ $index }}"
                            class="h-2 rounded-full transition-all duration-300"
                            :class="active === {{ $index }} ? 'w-6' : 'w-2'"
                            :style="active === {{ $index }} ? 'background: var(--glass-cyan-text);' : 'background: var(--glass-border-strong);'"
                        ></button>
                    @endforeach
                </div>

                <div class="flex items-center gap-1.5">
                    <button
                        type="button"
                        aria-label="Previous slide"
                        @click="prev()"
                        class="glass-button glass-surface-subtle rounded-full p-1.5"
                        style="color: var(--glass-text);"
                    >
                        <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5 8.25 12l7.5-7.5" /></svg>
                    </button>
                    <button
                        type="button"
                        aria-label="Next slide"
                        @click="next()"
                        class="glass-button glass-surface-subtle rounded-full p-1.5"
                        style="color: var(--glass-text);"
                    >
                        <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5" /></svg>
                    </button>
                </div>
            </div>
        @endif
    </div>
</div>
