@props([
    'currentPage' => 1,
    'lastPage' => 1,
    'baseUrl' => '?page=',
    'onEachSide' => 1,
])

@php
    $current = max(1, (int) $currentPage);
    $last = max(1, (int) $lastPage);
    $pages = [];

    if ($last <= 7) {
        $pages = range(1, $last);
    } else {
        $pages[] = 1;
        $start = max(2, $current - $onEachSide);
        $end = min($last - 1, $current + $onEachSide);
        if ($start > 2) {
            $pages[] = '...';
        }
        for ($i = $start; $i <= $end; $i++) {
            $pages[] = $i;
        }
        if ($end < $last - 1) {
            $pages[] = '...';
        }
        $pages[] = $last;
    }
@endphp

<nav aria-label="Pagination" {{ $attributes->class(['inline-flex items-center gap-1 glass-surface glass-highlight rounded-2xl p-1.5']) }}>
    @if($current > 1)
        <a
            href="{{ $baseUrl . ($current - 1) }}"
            aria-label="Previous page"
            class="glass-hover inline-flex items-center justify-center size-8 rounded-xl text-sm transition-colors"
            style="color: var(--glass-text);"
        >
            <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5 8.25 12l7.5-7.5" /></svg>
        </a>
    @else
        <span aria-disabled="true" class="inline-flex items-center justify-center size-8 rounded-xl opacity-35" style="color: var(--glass-text-muted);">
            <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5 8.25 12l7.5-7.5" /></svg>
        </span>
    @endif

    @foreach($pages as $page)
        @if($page === '...')
            <span class="inline-flex items-center justify-center size-8 text-xs select-none" style="color: var(--glass-text-faint);">…</span>
        @elseif($page === $current)
            <span
                aria-current="page"
                class="glass-surface-strong inline-flex items-center justify-center size-8 rounded-xl text-xs font-semibold"
                style="color: var(--glass-cyan-text); border-color: var(--glass-cyan-bg);"
            >{{ $page }}</span>
        @else
            <a
                href="{{ $baseUrl . $page }}"
                class="glass-hover inline-flex items-center justify-center size-8 rounded-xl text-xs font-medium transition-colors"
                style="color: var(--glass-text-muted);"
            >{{ $page }}</a>
        @endif
    @endforeach

    @if($current < $last)
        <a
            href="{{ $baseUrl . ($current + 1) }}"
            aria-label="Next page"
            class="glass-hover inline-flex items-center justify-center size-8 rounded-xl text-sm transition-colors"
            style="color: var(--glass-text);"
        >
            <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5" /></svg>
        </a>
    @else
        <span aria-disabled="true" class="inline-flex items-center justify-center size-8 rounded-xl opacity-35" style="color: var(--glass-text-muted);">
            <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5" /></svg>
        </span>
    @endif
</nav>
