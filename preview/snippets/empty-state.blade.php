<x-glass.empty-state
    class="w-full"
    variant="inbox"
    title="No deployments yet"
    description="Connect a repository to trigger your first automated rollout."
>
    <x-slot:action>
        <x-glass.button variant="primary" size="sm" :glow="true">New Deployment</x-glass.button>
    </x-slot:action>
</x-glass.empty-state>
