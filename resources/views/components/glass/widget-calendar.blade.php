@props([
    'month' => null,
    'year' => null,
    'events' => [],
])

@php
    $month = $month ?? now()->month;
    $year = $year ?? now()->year;
    $date = \Carbon\Carbon::create($year, $month, 1);
    $daysInMonth = $date->daysInMonth;
    $startDay = $date->dayOfWeek;
    $today = now()->day;
    $isCurrentMonth = now()->month === $month && now()->year === $year;
    $eventDays = collect($events)->pluck('day')->toArray();
    $weekdays = ['Su', 'Mo', 'Tu', 'We', 'Th', 'Fr', 'Sa'];
@endphp

<x-glass.card class="p-5">
    <div class="flex items-center justify-between mb-4">
        <h3 class="text-sm font-semibold" style="color: var(--glass-text);">{{ $date->format('F Y') }}</h3>
    </div>

    <div class="grid grid-cols-7 gap-1 text-center">
        @foreach($weekdays as $day)
            <span class="text-[10px] font-medium py-1" style="color: var(--glass-text-faint);">{{ $day }}</span>
        @endforeach

        @for($i = 0; $i < $startDay; $i++)
            <span></span>
        @endfor

        @for($d = 1; $d <= $daysInMonth; $d++)
            @php
                $isToday = $isCurrentMonth && $d === $today;
                $hasEvent = in_array($d, $eventDays);
            @endphp
            <button
                type="button"
                class="relative text-xs py-1.5 rounded-lg transition-colors {{ $isToday ? '' : 'glass-hover' }}"
                style="{{ $isToday ? 'background: var(--glass-cyan-bg); color: var(--glass-cyan-text); box-shadow: 0 0 8px var(--glass-cyan-glow);' : 'color: var(--glass-text-muted);' }}"
            >
                {{ $d }}
                @if($hasEvent)
                    <span class="absolute bottom-0.5 left-1/2 -translate-x-1/2 size-1 rounded-full" style="background: var(--glass-cyan-text);"></span>
                @endif
            </button>
        @endfor
    </div>
</x-glass.card>
