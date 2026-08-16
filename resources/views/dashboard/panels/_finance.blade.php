{{-- Admin-only revenue breakdown.
     "Collected" = paid invoices. Unpaid work is shown separately as Outstanding
     so the headline figure can't overstate what the clinic actually took in. --}}

<div class="grid grid-cols-1 xl:grid-cols-3 gap-5 mb-6">
    <div class="xl:col-span-2 rounded-xl bg-clinic-accent shadow-accent p-6 text-white">
        <div class="flex flex-wrap items-start justify-between gap-3 mb-1">
            <div>
                <p class="text-sm font-medium text-white/80">Revenue Collected</p>
                <p class="text-3xl font-heading font-bold tabular-nums mt-1">
                    ${{ number_format($collectedUsd, 2) }}
                </p>
                <p class="text-xs text-white/70 mt-1 tabular-nums">
                    {{ number_format($collectedUsd * \App\Models\Setting::get('exchange_rate_riel', config('clinic.exchange_rate_riel'))) }} ៛
                </p>
            </div>

            <div class="text-right">
                <span class="text-xs bg-white/15 px-2.5 py-1 rounded-full">Paid invoices only</span>
                <p class="text-sm text-white/80 mt-3">This month</p>
                <p class="text-lg font-semibold tabular-nums">${{ number_format($collectedThisMonthUsd, 2) }}</p>
            </div>
        </div>

        <div class="grid grid-cols-3 gap-4 pt-4 mt-4 border-t border-white/20 text-sm">
            <div>
                <p class="text-white/75">Pharmacy</p>
                <p class="font-semibold tabular-nums">${{ number_format($medicineCollectedUsd, 2) }}</p>
            </div>
            <div>
                <p class="text-white/75">Rooms</p>
                <p class="font-semibold tabular-nums">${{ number_format($roomCollectedUsd, 2) }}</p>
            </div>
            <div>
                <p class="text-white/75">Treatments</p>
                <p class="font-semibold tabular-nums">${{ number_format($illCollectedUsd, 2) }}</p>
            </div>
        </div>
    </div>

    <x-card title="Unpaid Invoices" subtitle="Awaiting payment">
        <p class="text-3xl font-heading font-bold text-clinic-warning tabular-nums">
            ${{ number_format($outstandingTotalUsd, 2) }}
        </p>
        <p class="text-xs text-clinic-muted mt-1 tabular-nums">
            {{ number_format($outstandingTotalUsd * \App\Models\Setting::get('exchange_rate_riel', config('clinic.exchange_rate_riel'))) }} ៛
        </p>

        <div class="mt-4 pt-4 border-t border-clinic-border">
            <p class="text-sm text-clinic-text">
                across <span class="font-semibold text-clinic-heading">{{ $unpaidInvoiceCount }}</span>
                {{ Str::plural('invoice', $unpaidInvoiceCount) }}
            </p>
        </div>

        <div class="grid grid-cols-3 gap-2 mt-4">
            <a href="{{ route('ill-invoices.index') }}" class="btn btn-sm btn-secondary">Treat.</a>
            <a href="{{ route('medicine-invoices.index') }}" class="btn btn-sm btn-secondary">Pharm.</a>
            <a href="{{ route('room-invoices.index') }}" class="btn btn-sm btn-secondary">Rooms</a>
        </div>
    </x-card>
</div>
