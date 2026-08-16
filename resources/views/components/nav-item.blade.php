@props([
    'href',
    'label',
    'icon' => null,
    // Route-name patterns that should light this item up, e.g. ['rooms.*', 'room-types.*'].
    'patterns' => [],
    // Explicit override when route patterns aren't the right test.
    'active' => null,
    // Optional count pill (pending appointments, low stock, …).
    'count' => null,
    'countTone' => 'warning',
    'tone' => 'default',
])

@php
    $isActive = $active ?? (count($patterns) > 0 && request()->routeIs(...$patterns));

    $base = 'group flex items-center justify-between gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-colors';

    $state = match (true) {
        $isActive => 'bg-clinic-accent text-white font-semibold shadow-accent',
        $tone === 'highlight' => 'text-clinic-warning-text bg-clinic-warning-soft hover:bg-clinic-warning/10',
        default => 'text-clinic-text hover:bg-slate-100 hover:text-clinic-heading',
    };

    $countClasses = $isActive
        ? 'bg-white text-clinic-accent'
        : match ($countTone) {
            'danger' => 'bg-clinic-danger text-white',
            default => 'bg-clinic-warning text-white',
        };
@endphp

<a href="{{ $href }}" @if ($isActive) aria-current="page" @endif
    {{ $attributes->class([$base, $state]) }}>
    <span class="flex items-center gap-3 min-w-0">
        @if ($icon)
            <x-icon :name="$icon" class="w-[18px] h-[18px] flex-shrink-0" />
        @endif
        <span class="truncate">{{ $label }}</span>
    </span>

    @if ($count)
        <span class="px-2 py-0.5 text-[10px] font-bold rounded-full flex-shrink-0 tabular-nums {{ $countClasses }}">
            {{ $count }}
        </span>
    @endif
</a>
