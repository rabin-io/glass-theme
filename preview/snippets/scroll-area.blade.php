<x-glass.scroll-area maxHeight="120px" class="w-full glass-surface-subtle rounded-xl p-3 space-y-2">
    @foreach(['System initialized', 'Cache warmed (14 ms)', 'Cluster synced', 'Snapshot archived', 'Health checks green', 'Metrics flushed'] as $line)
        <div class="text-xs px-2.5 py-1.5 rounded-lg glass-surface-subtle" style="color: var(--glass-text-muted);">{{ $line }}</div>
    @endforeach
</x-glass.scroll-area>
