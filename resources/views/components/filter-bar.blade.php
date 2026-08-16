@props([
    // Route to reset to when clearing.
    'action' => null,
    // Query keys this bar controls — used to decide whether to show "Clear".
    'keys' => [],
])

<form method="GET" {{ $attributes->class('clinic-card p-4 mb-4 flex flex-wrap items-end gap-4 print:hidden') }}>
    {{ $slot }}

    <div class="flex items-end gap-2 ml-auto">
        @isset($extra)
            {{ $extra }}
        @endisset

        <button type="submit" class="btn btn-primary">
            <x-icon name="filter" class="w-4 h-4" />
            Filter
        </button>

        @if ($action && count($keys) && request()->anyFilled($keys))
            <a href="{{ $action }}" class="btn btn-secondary">Clear</a>
        @endif
    </div>
</form>
