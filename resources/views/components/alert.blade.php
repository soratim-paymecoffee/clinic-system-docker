@props(['type' => 'success'])

@php
    // Success messages are transient confirmations — fading them is fine.
    // Errors must stay until dismissed, or the user misses why something failed.
    $autoDismiss = $type === 'success';

    [$wrapper, $iconName, $iconTone] = match ($type) {
        'success' => ['border-clinic-success bg-clinic-success-soft text-clinic-success-text', 'check', 'text-clinic-success'],
        'warning' => ['border-clinic-warning bg-clinic-warning-soft text-clinic-warning-text', 'warning', 'text-clinic-warning'],
        'info' => ['border-clinic-info bg-clinic-info-soft text-clinic-info-text', 'activity', 'text-clinic-info'],
        default => ['border-clinic-danger bg-clinic-danger-soft text-clinic-danger-text', 'warning', 'text-clinic-danger'],
    };
@endphp

<div x-data="{ show: true }" @if ($autoDismiss) x-init="setTimeout(() => show = false, 5000)" @endif x-show="show" x-transition
    role="{{ $type === 'success' ? 'status' : 'alert' }}"
    {{ $attributes->class(['clinic-card flex items-start gap-3 p-4 mb-4 border-l-4', $wrapper]) }}>

    <x-icon :name="$iconName" class="w-5 h-5 flex-shrink-0 mt-px {{ $iconTone }}" />

    <div class="flex-1 text-sm font-medium min-w-0">{{ $slot }}</div>

    <button type="button" @click="show = false" aria-label="Dismiss"
        class="flex-shrink-0 opacity-50 hover:opacity-100 transition-opacity">
        <x-icon name="close" class="w-4 h-4" />
    </button>
</div>
