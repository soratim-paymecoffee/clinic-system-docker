@props([
    'usd' => 0,
    // 'stacked' shows USD over riel (tables); 'inline' puts them on one line (headings).
    'layout' => 'stacked',
    'tone' => 'default',
])

@php
    $usd = (float) $usd;
    $riel = round($usd * \App\Models\Setting::get('exchange_rate_riel', config('clinic.exchange_rate_riel')));

    $primaryTone = match ($tone) {
        'inverse' => 'text-white',
        'success' => 'text-clinic-success-text',
        'danger' => 'text-clinic-danger-text',
        default => 'text-clinic-heading',
    };

    $secondaryTone = $tone === 'inverse' ? 'text-white/70' : 'text-clinic-muted';
@endphp

@if ($layout === 'inline')
    <span {{ $attributes->class('tabular-nums whitespace-nowrap') }}>
        <span class="{{ $primaryTone }}">${{ number_format($usd, 2) }}</span>
        <span class="{{ $secondaryTone }}">/ {{ number_format($riel) }} ៛</span>
    </span>
@else
    <span {{ $attributes->class('block tabular-nums whitespace-nowrap') }}>
        <span class="block font-medium {{ $primaryTone }}">${{ number_format($usd, 2) }}</span>
        <span class="block text-xs {{ $secondaryTone }}">{{ number_format($riel) }} ៛</span>
    </span>
@endif
