@props([
    'columns' => [],
    'footer' => false,
])

<x-glass.card {{ $attributes->merge(['class' => 'overflow-hidden']) }}>
    <div class="overflow-x-auto glass-scrollbar">
        <table class="w-full">
            @if(count($columns) > 0)
                <thead>
                    <tr style="border-bottom: 1px solid var(--glass-border-subtle);">
                        @foreach($columns as $col)
                            <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider" style="color: var(--glass-text-faint);">{{ $col }}</th>
                        @endforeach
                    </tr>
                </thead>
            @elseif(isset($head))
                <thead>{{ $head }}</thead>
            @endif

            <tbody>
                {{ $slot }}
            </tbody>

            @if($footer && isset($foot))
                <tfoot style="border-top: 1px solid var(--glass-border-subtle);">
                    {{ $foot }}
                </tfoot>
            @endif
        </table>
    </div>
</x-glass.card>
