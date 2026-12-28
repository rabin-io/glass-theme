<x-glass.select
    class="w-full max-w-xs"
    label="Region"
    value="us-east"
    :options="[
        ['value' => 'us-east', 'label' => 'US East (Virginia)'],
        ['value' => 'eu-west', 'label' => 'EU West (Frankfurt)'],
        ['value' => 'ap-south', 'label' => 'AP South (Tokyo)'],
    ]"
/>
