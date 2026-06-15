@props([
    'placeholder' => 'Type a command or search...',
])

<div
    {{ $attributes }}
    x-data="{
        open: false,
        search: '',
        items: [],
        filtered: [],
        selectedIndex: 0,
        init() {
            this.$watch('open', (val) => {
                if (val) this.$nextTick(() => {
                    this.items = [...this.$refs.items.querySelectorAll('[data-command-item]')].map((el, i) => ({
                        el,
                        text: el.textContent.toLowerCase(),
                        index: i
                    }));
                    this.filter();
                });
            });
        },
        filter() {
            const q = this.search.toLowerCase();
            this.items.forEach(item => {
                const match = !q || item.text.includes(q);
                item.el.style.display = match ? '' : 'none';
            });
            this.selectedIndex = 0;
        }
    }"
    @keydown.meta.k.window.prevent="open = !open"
    @keydown.ctrl.k.window.prevent="open = !open"
    @keydown.escape.window="open = false"
>
    <template x-teleport="body">
        <div x-show="open" x-cloak class="fixed inset-0 z-50 flex items-start justify-center pt-[20vh] p-4">
            <div class="glass-backdrop fixed inset-0" @click="open = false"
                 x-show="open"
                 x-transition:enter="transition ease-out duration-150"
                 x-transition:enter-start="opacity-0"
                 x-transition:enter-end="opacity-100"
                 x-transition:leave="transition ease-in duration-100"
                 x-transition:leave-start="opacity-100"
                 x-transition:leave-end="opacity-0"
            ></div>

            <div class="glass-surface-strong glass-highlight rounded-2xl w-full max-w-lg relative z-10 overflow-hidden"
                 x-show="open"
                 x-transition:enter="transition ease-out duration-150"
                 x-transition:enter-start="opacity-0 scale-95"
                 x-transition:enter-end="opacity-100 scale-100"
                 x-transition:leave="transition ease-in duration-100"
                 x-transition:leave-start="opacity-100 scale-100"
                 x-transition:leave-end="opacity-0 scale-95"
            >
                <div class="flex items-center gap-3 px-4 py-3" style="border-bottom: 1px solid var(--glass-border-subtle);">
                    <svg class="size-5 flex-shrink-0" style="color: var(--glass-text-muted);" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" /></svg>
                    <input
                        type="text"
                        x-model="search"
                        @input="filter()"
                        placeholder="{{ $placeholder }}"
                        class="flex-1 bg-transparent border-none outline-none text-sm"
                        style="color: var(--glass-text);"
                        x-ref="searchInput"
                        x-init="$watch('open', v => { if (v) $nextTick(() => $refs.searchInput.focus()) })"
                    />
                    <kbd class="text-[10px] px-1.5 py-0.5 rounded glass-badge" style="color: var(--glass-text-faint);">ESC</kbd>
                </div>

                <div class="max-h-64 overflow-y-auto glass-scrollbar p-2" x-ref="items">
                    {{ $slot }}
                </div>
            </div>
        </div>
    </template>
</div>
