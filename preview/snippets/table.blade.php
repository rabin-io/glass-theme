<x-glass.table class="w-full" :columns="['Node', 'Region', 'Status']">
    <tr class="glass-table-row text-xs">
        <td class="px-4 py-2.5 font-medium" style="color: var(--glass-text);">edge-01</td>
        <td class="px-4 py-2.5" style="color: var(--glass-text-muted);">eu-central</td>
        <td class="px-4 py-2.5"><x-glass.status-badge status="Online" color="emerald" /></td>
    </tr>
    <tr class="glass-table-row text-xs">
        <td class="px-4 py-2.5 font-medium" style="color: var(--glass-text);">edge-02</td>
        <td class="px-4 py-2.5" style="color: var(--glass-text-muted);">us-east</td>
        <td class="px-4 py-2.5"><x-glass.status-badge status="Syncing" color="amber" /></td>
    </tr>
</x-glass.table>
