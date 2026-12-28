<x-glass.tabs
    class="w-full"
    :tabs="[
        ['id' => 'general', 'label' => 'General'],
        ['id' => 'appearance', 'label' => 'Appearance'],
        ['id' => 'security', 'label' => 'Security'],
    ]"
>
    <x-slot:general>
        <p class="text-xs glass-surface-subtle rounded-xl p-3" style="color: var(--glass-text-muted);">Workspace name, default timezone, and billing contact.</p>
    </x-slot:general>
    <x-slot:appearance>
        <p class="text-xs glass-surface-subtle rounded-xl p-3" style="color: var(--glass-text-muted);">Customize blur radius, saturation, and light/dark scheme.</p>
    </x-slot:appearance>
    <x-slot:security>
        <p class="text-xs glass-surface-subtle rounded-xl p-3" style="color: var(--glass-text-muted);">Passkeys, SSO enforcement, and API token scopes.</p>
    </x-slot:security>
</x-glass.tabs>
