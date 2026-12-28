<x-glass.navbar class="w-full">
    <x-slot:brand>
        <span class="size-2.5 rounded-full" style="background: var(--glass-cyan-text); box-shadow: 0 0 8px var(--glass-cyan-glow);"></span>
        <span class="text-sm font-semibold">GlassUI</span>
    </x-slot:brand>
    <x-slot:links>
        <a href="#navbar" class="px-2.5 py-1 rounded-lg text-xs font-medium glass-surface-subtle" style="color: var(--glass-text);">Overview</a>
        <a href="#navbar" class="px-2.5 py-1 rounded-lg text-xs font-medium glass-hover" style="color: var(--glass-text-muted);">Components</a>
        <a href="#navbar" class="px-2.5 py-1 rounded-lg text-xs font-medium glass-hover" style="color: var(--glass-text-muted);">Tokens</a>
    </x-slot:links>
    <x-slot:actions>
        <x-glass.button size="sm" variant="primary">Install</x-glass.button>
    </x-slot:actions>
</x-glass.navbar>
