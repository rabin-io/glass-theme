@props([
    'tabs',
    'active' => null,
])

@php
    $defaultActive = $active ?? ($tabs[0]['id'] ?? '');
@endphp

<div
    {{ $attributes }}
    x-data="{ activeTab: '{{ $defaultActive }}' }"
>
    <div role="tablist" class="glass-surface rounded-xl p-1 flex gap-1 mb-4">
        @foreach($tabs as $tab)
            <button
                type="button"
                role="tab"
                :aria-selected="activeTab === '{{ $tab['id'] }}'"
                class="flex-1 px-4 py-2 text-sm font-medium rounded-lg transition-all"
                :class="activeTab === '{{ $tab['id'] }}'
                    ? 'glass-surface-strong'
                    : 'glass-hover'"
                :style="activeTab === '{{ $tab['id'] }}'
                    ? 'color: var(--glass-text);'
                    : 'color: var(--glass-text-muted);'"
                @click="activeTab = '{{ $tab['id'] }}'"
            >
                {{ $tab['label'] }}
            </button>
        @endforeach
    </div>

    @foreach($tabs as $tab)
        <div role="tabpanel" x-show="activeTab === '{{ $tab['id'] }}'" x-cloak>
            {{ ${$tab['id']} ?? '' }}
        </div>
    @endforeach
</div>
