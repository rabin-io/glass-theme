<x-glass.dropdown
    :items="[
        ['label' => 'Edit Profile', 'shortcut' => '⌘E'],
        ['label' => 'Preferences', 'shortcut' => '⌘,'],
        ['separator' => true],
        ['label' => 'Sign Out', 'danger' => true],
    ]"
>
    <x-slot:trigger>
        <x-glass.button>Account Menu ▾</x-glass.button>
    </x-slot:trigger>
</x-glass.dropdown>
