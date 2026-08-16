{{-- A doctor's dashboard is their own worklist. No clinic finances here. --}}

@if (! $doctor)
    <x-card>
        <x-empty-state icon="doctors"
            message="Your login isn't linked to a doctor record yet, so there's no schedule to show. Ask an administrator to link your account." />
    </x-card>
@else
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">
        <x-stat-card label="Today's Patients" :value="$todaysAppointments->count()" icon="appointments"
            :hint="now()->format('l, F j')" />

        <x-stat-card label="Still To See" :value="$pendingForMe" icon="clock"
            :tone="$pendingForMe > 0 ? 'warning' : 'success'"
            :hint="$pendingForMe > 0 ? 'Pending or confirmed' : 'Nothing left in the queue'" />

        <x-stat-card label="Completed Today" :value="$seenToday" icon="check" tone="success" />
    </div>

    <x-card class="mb-6" title="My Schedule Today" :subtitle="now()->format('l, F j, Y')">
        <x-slot:headerAction>
            <a href="{{ route('appointments.index') }}" class="link-accent text-sm">All appointments &rarr;</a>
        </x-slot:headerAction>

        @forelse ($todaysAppointments as $appt)
            <div class="flex flex-wrap items-center gap-4 py-3 border-b border-clinic-border/60 last:border-0">
                <div class="w-16 flex-shrink-0 text-center">
                    <p class="text-sm font-semibold text-clinic-heading tabular-nums">
                        {{ $appt->appointment_at->format('g:i') }}
                    </p>
                    <p class="text-[10px] uppercase text-clinic-muted">{{ $appt->appointment_at->format('A') }}</p>
                </div>

                <div class="flex-1 min-w-0">
                    <a href="{{ route('patients.show', $appt->patient) }}"
                        class="font-medium text-clinic-heading hover:text-clinic-accent truncate block">
                        {{ $appt->patient->name }}
                    </a>
                    <p class="text-xs text-clinic-text">
                        {{ $appt->patient->age ? $appt->patient->age . ' yrs' : 'Age unknown' }}
                        @if ($appt->patient->gender)
                            · {{ ucfirst($appt->patient->gender) }}
                        @endif
                        @if ($appt->patient->phone)
                            · {{ $appt->patient->phone }}
                        @endif
                    </p>
                    @if ($appt->note)
                        <p class="text-xs text-clinic-muted italic mt-0.5 truncate">“{{ $appt->note }}”</p>
                    @endif
                </div>

                <x-badge :status="$appt->status" class="flex-shrink-0" />

                @if ($appt->status === 'confirmed')
                    <form action="{{ route('appointments.updateStatus', $appt) }}" method="POST"
                        class="flex-shrink-0 print:hidden">
                        @csrf @method('PATCH')
                        <input type="hidden" name="status" value="done">
                        <button type="submit" class="btn btn-sm btn-primary">Mark seen</button>
                    </form>
                @endif
            </div>
        @empty
            <x-empty-state icon="appointments" message="You have no appointments scheduled today." />
        @endforelse
    </x-card>

    <x-card title="Coming Up" subtitle="Your next confirmed and pending appointments">
        @forelse ($upcomingAppointments as $appt)
            <div class="flex items-center justify-between gap-4 py-2.5 border-b border-clinic-border/60 last:border-0">
                <div class="min-w-0">
                    <p class="text-sm font-medium text-clinic-heading truncate">{{ $appt->patient->name }}</p>
                    <p class="text-xs text-clinic-muted">{{ $appt->appointment_at->format('D, M j · g:i A') }}</p>
                </div>
                <x-badge :status="$appt->status" class="flex-shrink-0" />
            </div>
        @empty
            <x-empty-state icon="clock" message="Nothing scheduled beyond today." />
        @endforelse
    </x-card>
@endif
