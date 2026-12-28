<div class="grid grid-cols-1 sm:grid-cols-2 gap-3 w-full">
    <x-glass.card class="p-4" :glow="true" color="cyan">
        <p class="text-sm font-semibold" style="color: var(--glass-text);">Default Glass Card</p>
        <p class="text-xs mt-1" style="color: var(--glass-text-muted);">Directional liquid sheen with top specular edge.</p>
    </x-glass.card>
    <x-glass.card variant="strong" class="p-4">
        <p class="text-sm font-semibold" style="color: var(--glass-text);">Strong Surface</p>
        <p class="text-xs mt-1" style="color: var(--glass-text-muted);">Higher opacity and deeper blur for emphasis.</p>
    </x-glass.card>
</div>
