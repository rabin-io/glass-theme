<x-glass.dock>
    @foreach([['H', 'cyan'], ['S', 'purple'], ['M', 'blue'], ['N', 'emerald'], ['P', 'amber']] as [$letter, $c])
        <button type="button" class="glass-dock-item size-10 rounded-xl flex items-center justify-center text-xs font-semibold" style="background: var(--glass-{{ $c }}-bg); color: var(--glass-{{ $c }}-text);">{{ $letter }}</button>
    @endforeach
</x-glass.dock>
