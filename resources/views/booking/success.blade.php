<x-layouts.public title="Appointment Requested">
    <div class="max-w-lg mx-auto">
        <div class="clinic-card p-8 text-center mb-6">
            <div class="w-14 h-14 rounded-full bg-emerald-100 text-emerald-600 flex items-center justify-center mx-auto mb-4 text-2xl">
                ✓
            </div>
            <h1 class="text-xl font-heading font-bold text-clinic-heading mb-2">Appointment Requested</h1>
            <p class="text-sm text-clinic-text">
                Thank you! Please review your details below — our staff will confirm your visit shortly.
            </p>
        </div>

        <div class="clinic-card p-6 mb-6">
            <h2 class="text-sm font-semibold uppercase tracking-wide text-slate-400 mb-4">Appointment Details</h2>
            <dl class="space-y-3 text-sm">
                <div class="flex justify-between">
                    <dt class="text-clinic-text">Patient Name</dt>
                    <dd class="font-medium text-clinic-heading">{{ $appointment->patient->name }}</dd>
                </div>
                <div class="flex justify-between">
                    <dt class="text-clinic-text">Phone</dt>
                    <dd class="font-medium text-clinic-heading">{{ $appointment->patient->phone }}</dd>
                </div>
                <div class="flex justify-between">
                    <dt class="text-clinic-text">Department</dt>
                    <dd class="font-medium text-clinic-heading">{{ $appointment->doctor->department->name ?? '—' }}</dd>
                </div>
                <div class="flex justify-between">
                    <dt class="text-clinic-text">Doctor</dt>
                    <dd class="font-medium text-clinic-heading">{{ $appointment->doctor->name }}</dd>
                </div>
                <div class="flex justify-between">
                    <dt class="text-clinic-text">Date & Time</dt>
                    <dd class="font-medium text-clinic-heading">{{ $appointment->appointment_at->format('M d, Y g:i A') }}</dd>
                </div>
                <div class="flex justify-between items-center">
                    <dt class="text-clinic-text">Status</dt>
                    <dd>
                        <span class="text-xs px-2 py-1 rounded-full bg-amber-100 text-amber-700 capitalize">{{ $appointment->status }}</span>
                    </dd>
                </div>
                @if($appointment->note)
                    <div class="pt-2 border-t border-slate-100">
                        <dt class="text-clinic-text mb-1">Note</dt>
                        <dd class="text-clinic-heading">{{ $appointment->note }}</dd>
                    </div>
                @endif
            </dl>
        </div>

        <div class="flex gap-3">
            <a href="{{ route('booking.create') }}"
               class="flex-1 text-center bg-clinic-accent hover:bg-clinic-accent-hover text-white font-semibold py-2.5 rounded-lg">
                Book Another
            </a>
            <a href="{{ route('home') }}"
               class="flex-1 text-center border border-slate-200 text-clinic-text hover:bg-slate-50 font-semibold py-2.5 rounded-lg">
                Back to Home
            </a>
        </div>
    </div>
</x-layouts.public>