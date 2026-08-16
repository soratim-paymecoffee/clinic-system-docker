<x-layouts.dashboard title="Patient Details">
    <div class="max-w-3xl mx-auto">
        <div class="flex items-center justify-between mb-6">
            <h2 class="text-2xl font-heading font-bold text-clinic-heading">{{ $patient->name }}</h2>
            <a href="{{ route('patients.index') }}" class="text-sm text-clinic-accent hover:underline">← Back to list</a>
        </div>

        <div class="clinic-card p-6 mb-6">
            <dl class="grid grid-cols-2 gap-4 text-sm">
                <div><dt class="text-slate-400 text-xs uppercase">Gender</dt><dd class="font-medium text-clinic-heading capitalize">{{ $patient->gender ?? '—' }}</dd></div>
                <div><dt class="text-slate-400 text-xs uppercase">Age</dt><dd class="font-medium text-clinic-heading">{{ $patient->age ?? '—' }}</dd></div>
                <div><dt class="text-slate-400 text-xs uppercase">Phone</dt><dd class="font-medium text-clinic-heading">{{ $patient->phone ?? '—' }}</dd></div>
                <div><dt class="text-slate-400 text-xs uppercase">Registered</dt><dd class="font-medium text-clinic-heading">{{ $patient->registered_date?->format('M d, Y g:i A') }}</dd></div>
            </dl>
        </div>

        <div class="clinic-card p-6 mb-6">
            <h3 class="font-heading font-semibold text-clinic-heading mb-3">Appointments</h3>
            @forelse($patient->appointments as $appt)
                <div class="flex justify-between text-sm py-2 border-b border-slate-50 last:border-0">
                    <span class="text-clinic-text">{{ $appt->doctor->name }} — {{ $appt->appointment_at->format('M d, Y g:i A') }}</span>
                    <span class="text-xs px-2 py-1 rounded-full bg-slate-100 text-slate-600 capitalize">{{ $appt->status }}</span>
                </div>
            @empty
                <p class="text-sm text-clinic-text">No appointments recorded.</p>
            @endforelse
        </div>

        <div class="clinic-card p-6">
            <h3 class="font-heading font-semibold text-clinic-heading mb-3">Invoice History</h3>
            @php $allInvoices = $patient->illInvoices->concat($patient->medicineInvoices)->concat($patient->roomInvoices)->sortByDesc('created_at'); @endphp
            @forelse($allInvoices as $inv)
                <div class="flex justify-between text-sm py-2 border-b border-slate-50 last:border-0">
                    <span class="text-clinic-text">{{ class_basename($inv) }} #{{ $inv->id }}</span>
                    <span class="text-clinic-heading font-medium">${{ number_format($inv->total_usd, 2) }}</span>
                </div>
            @empty
                <p class="text-sm text-clinic-text">No invoices yet.</p>
            @endforelse
        </div>
    </div>
</x-layouts.dashboard>