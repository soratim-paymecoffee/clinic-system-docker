@props([
    // Either pass a known status string (auto-coloured) or an explicit tone.
    'status' => null,
    'tone' => null,
])

@php
    // Single source of truth for status colours across the whole app.
    // Anything unrecognised falls back to 'neutral' rather than throwing —
    // adding a new status must never break a page.
    $tone ??= match ($status) {
        'paid', 'done', 'available', 'active', 'created' => 'success',
        'pending', 'occupied', 'low' => 'warning',
        'cancelled', 'deleted', 'overdue' => 'danger',
        'confirmed', 'updated', 'in_progress' => 'info',
        default => 'neutral',
    };

    $classes = match ($tone) {
        'success' => 'bg-clinic-success-soft text-clinic-success-text ring-clinic-success/20',
        'warning' => 'bg-clinic-warning-soft text-clinic-warning-text ring-clinic-warning/20',
        'danger' => 'bg-clinic-danger-soft text-clinic-danger-text ring-clinic-danger/20',
        'info' => 'bg-clinic-info-soft text-clinic-info-text ring-clinic-info/20',
        'accent' => 'bg-clinic-accent-soft text-clinic-accent-hover ring-clinic-accent/20',
        default => 'bg-slate-100 text-slate-600 ring-slate-300/40',
    };
@endphp

<span
    {{ $attributes->class(['inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-xs font-semibold capitalize ring-1 ring-inset', $classes]) }}>
    {{ $slot->isEmpty() ? str_replace('_', ' ', (string) $status) : $slot }}
</span>
