<x-glass.stepper
    class="w-full"
    :current="1"
    color="cyan"
    :steps="[
        ['label' => 'Account', 'description' => 'Identity'],
        ['label' => 'Cluster', 'description' => 'Region & sizing'],
        ['label' => 'Deploy', 'description' => 'Launch'],
    ]"
/>
