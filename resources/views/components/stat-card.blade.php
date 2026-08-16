@props([
    'label',
    'value' => null,
    'hint' => null,
    'icon' => null,
    'href' => null,
    'tone' => 'default',
])

@php
    $iconTone = match ($tone) {
        'success' => 'bg-clinic-success-soft text-clinic-success',
        'warning' => 'bg-clinic-warning-soft text-clinic-warning',
        'danger' => 'bg-clinic-danger-soft text-clinic-danger',
        'info' => 'bg-clinic-info-soft text-clinic-info',
        default => 'bg-clinic-accent-soft text-clinic-accent',
    };

    $valueTone = match ($tone) {
        'danger' => 'text-clinic-danger',
        'warning' => 'text-clinic-warning',
        'success' => 'text-clinic-success',
        default => 'text-clinic-heading',
    };

    $tag = $href ? 'a' : 'div';
@endphp

<{{ $tag }} @if ($href) href="{{ $href }}" @endif
    {{ $attributes->class(['clinic-card p-5 block', 'hover:shadow-card-hover transition-shadow' => (bool) $href]) }}>

    <div class="flex items-start justify-between gap-3">
        <p class="text-sm font-medium text-clinic-text">{{ $label }}</p>
        @if ($icon)
            <span class="w-8 h-8 rounded-lg flex items-center justify-center flex-shrink-0 {{ $iconTone }}">
                <x-icon :name="$icon" class="w-4 h-4" />
            </span>
        @endif
    </div>

    <p class="mt-2 text-3xl font-heading font-bold tabular-nums {{ $valueTone }}">
        {{ $value ?? $slot }}
    </p>

    @if ($hint)
        <p class="mt-1 text-xs text-clinic-muted">{{ $hint }}</p>
    @endif

    @isset($footer)
        <div class="mt-2">{{ $footer }}</div>
    @endisset
</{{ $tag }}>
