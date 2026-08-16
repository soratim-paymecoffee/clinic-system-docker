<x-layouts.dashboard title="Invoice Detail">
    <div class="max-w-3xl mx-auto">
        <div class="flex items-center justify-between mb-6 print:hidden">
            <h2 class="text-2xl font-heading font-bold text-clinic-heading">Room Invoice #{{ $invoice->id }}</h2>
            <div class="flex items-center gap-4">
                @if (in_array(auth()->user()->role, ['admin', 'receptionist']))
                    <form action="{{ route('room-invoices.toggleStatus', $invoice) }}" method="POST">
                        @csrf @method('PATCH')
                        <button type="submit"
                            class="text-sm font-semibold px-4 py-2 rounded-lg border {{ $invoice->status === 'paid' ? 'text-amber-600 border-amber-200 hover:bg-amber-50' : 'text-emerald-600 border-emerald-200 hover:bg-emerald-50' }}">
                            @if ($invoice->status === 'paid')
                                Mark as Pending
                            @else
                                Mark as Paid
                            @endif
                        </button>
                    </form>
                @endif
                <button onclick="window.print()" class="bg-clinic-accent hover:bg-clinic-accent-hover text-white text-sm font-semibold px-4 py-2 rounded-lg">
                    🖨️ Print
                </button>
                <a href="{{ route('room-invoices.index') }}" class="text-sm text-clinic-accent hover:underline">← Back to list</a>
            </div>
        </div>

        <div class="clinic-card p-8 mb-6">
            {{-- Header --}}
            <div class="flex items-start justify-between mb-8 pb-6 border-b border-slate-100">
                <div>
                    <h1 class="text-xl font-heading font-bold text-clinic-heading">
                        GreatDoc<span class="text-clinic-accent">Clinic</span>
                    </h1>
                    <p class="text-xs text-clinic-text mt-2">Phnom Penh, Cambodia</p>
                    <p class="text-xs text-clinic-text">info@greatdocclinic.test</p>
                </div>
                <div class="text-right">
                    <span class="inline-block bg-clinic-accent text-white text-xs font-bold uppercase tracking-wide px-3 py-1 rounded">
                        Invoice
                    </span>
                    <span class="inline-block text-xs font-bold uppercase tracking-wide px-3 py-1 rounded ml-1 {{ $invoice->status === 'paid' ? 'bg-emerald-100 text-emerald-700' : 'bg-amber-100 text-amber-700' }}">
                        {{ $invoice->status }}
                    </span>
                    <p class="text-xs text-slate-400 mt-2">Invoice #</p>
                    <p class="text-sm font-medium text-clinic-heading">ROOM-{{ str_pad($invoice->id, 5, '0', STR_PAD_LEFT) }}</p>
                    <p class="text-xs text-slate-400 mt-1">{{ $invoice->start_date->format('M d, Y') }}</p>
                </div>
            </div>

            {{-- Patient + stay info --}}
            <div class="grid grid-cols-2 gap-4 text-sm mb-6">
                <div>
                    <p class="text-slate-400 text-xs uppercase tracking-wide">Billed To</p>
                    <p class="font-medium text-clinic-heading">{{ $invoice->patient->name }}</p>
                    @if ($invoice->patient->phone)
                        <p class="text-clinic-text text-xs">{{ $invoice->patient->phone }}</p>
                    @endif
                </div>
                <div class="text-right">
                    <p class="text-slate-400 text-xs uppercase tracking-wide">Room</p>
                    <p class="font-medium text-clinic-heading">{{ $invoice->room->room_number }} ({{ $invoice->room->roomType->name ?? '—' }})</p>
                </div>
            </div>

            {{-- Stay detail --}}
            <table class="w-full text-sm mb-4">
                <thead>
                    <tr class="bg-clinic-accent text-left text-xs uppercase tracking-wide text-white">
                        <th class="px-3 py-2 rounded-l-lg">Description</th>
                        <th class="px-3 py-2 text-right">Rate / Day</th>
                        <th class="px-3 py-2 text-center">Days</th>
                        <th class="px-3 py-2 text-right rounded-r-lg">Amount</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    <tr>
                        <td class="px-3 py-2 text-clinic-heading">
                            Room {{ $invoice->room->room_number }} stay
                            <div class="text-xs text-slate-400">
                                {{ $invoice->start_date->format('M d, Y') }} — {{ $invoice->end_date?->format('M d, Y') ?? 'ongoing' }}
                            </div>
                        </td>
                        <td class="px-3 py-2 text-right text-clinic-text">${{ number_format($invoice->room->price_per_day_usd, 2) }}</td>
                        <td class="px-3 py-2 text-center text-clinic-text">{{ $invoice->num_days }}</td>
                        <td class="px-3 py-2 text-right text-clinic-text">${{ number_format($invoice->total_usd, 2) }}</td>
                    </tr>
                </tbody>
            </table>

            {{-- Total --}}
            <div class="flex justify-end">
                <div class="w-60">
                    <div class="flex justify-between py-1 text-sm">
                        <span class="text-clinic-text">Subtotal</span>
                        <span class="text-clinic-heading font-medium">${{ number_format($invoice->total_usd, 2) }}</span>
                    </div>
                    <div class="flex justify-between items-start py-3 mt-1 border-t border-slate-200">
                        <span class="font-heading font-semibold text-clinic-heading pt-1">Total</span>
                        <div class="text-right">
                            <div class="font-heading font-bold text-lg text-clinic-heading">${{ number_format($invoice->total_usd, 2) }}</div>
                            <div class="text-xs text-slate-400">{{ number_format($invoice->rielValue('total_usd')) }} ៛</div>
                        </div>
                    </div>
                </div>
            </div>

            <p class="text-xs text-slate-400 text-center mt-10 pt-4 border-t border-slate-100">
                Thank you for choosing GreatDoc Clinic. For any inquiries, please contact us.
            </p>
        </div>
    </div>
</x-layouts.dashboard>
