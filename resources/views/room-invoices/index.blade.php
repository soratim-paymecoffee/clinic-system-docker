<x-layouts.dashboard title="Room Invoices">
    <div class="flex items-center justify-between mb-6">
        <div>
            <h2 class="text-2xl font-heading font-bold text-clinic-heading">Room Invoices</h2>
            <p class="text-sm text-clinic-text mt-1">{{ $invoices->total() }} total invoices</p>
        </div>
        <a href="{{ route('room-invoices.create') }}"
            class="bg-clinic-accent hover:bg-clinic-accent-hover text-white text-sm font-semibold px-4 py-2 rounded-lg">+
            New Invoice</a>
    </div>

    @if (session('success'))
        <x-alert type="success">{{ session('success') }}</x-alert>
    @endif
    @if (session('error'))
        <x-alert type="error">{{ session('error') }}</x-alert>
    @endif

    <div class="clinic-card overflow-hidden">
        <table class="w-full text-sm table-fixed">
            <thead>
                <tr class="bg-clinic-accent text-left text-xs uppercase tracking-wide text-white">
                    <th class="px-5 py-3 w-1/6">Patient</th>
                    <th class="px-5 py-3 w-1/6">Room</th>
                    <th class="px-5 py-3 w-1/6">Days</th>
                    <th class="px-5 py-3 w-1/6">Total</th>
                    <th class="px-5 py-3 w-1/6">Status</th>
                    <th class="px-5 py-3 w-1/6 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($invoices as $inv)
                    <tr class="hover:bg-slate-50">
                        <td class="px-5 py-3 font-medium text-clinic-heading">{{ $inv->patient->name }}</td>
                        <td class="px-5 py-3 text-clinic-text">{{ $inv->room->room_number ?? '—' }}</td>
                        <td class="px-5 py-3 text-clinic-text">{{ $inv->num_days }}</td>
                        <td class="px-5 py-3 text-clinic-text">
                            <div>{{ number_format($inv->rielValue('total_usd')) }} ៛</div>
                            <div class="text-xs text-slate-400">${{ number_format($inv->total_usd, 2) }}</div>
                        </td>
                        <td class="px-5 py-3">
                            <span class="text-xs px-2 py-1 rounded-full capitalize {{ $inv->status === 'paid' ? 'bg-emerald-100 text-emerald-700' : 'bg-amber-100 text-amber-700' }}">
                                {{ $inv->status }}
                            </span>
                        </td>
                        <td class="px-5 py-3 text-right space-x-2">
                            <a href="{{ route('room-invoices.show', $inv) }}"
                                class="text-clinic-accent hover:underline">View</a>
                            @if (auth()->user()->role === 'admin')
                                <x-delete-form :action="route('room-invoices.destroy', $inv)" label="this invoice" />
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-5 py-8 text-center text-clinic-text">No invoices yet.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-4">{{ $invoices->links() }}</div>
</x-layouts.dashboard>
