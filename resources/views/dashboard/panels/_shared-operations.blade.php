{{-- Operational panel shared by admin and receptionist. --}}

<div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4 mb-6">
    <x-stat-card label="Appointments Today" :value="$appointmentsToday" icon="appointments"
        :href="route('appointments.index')">
        <x-slot:footer>
            @if ($appointmentsPending)
                <x-badge tone="warning">{{ $appointmentsPending }} awaiting confirmation</x-badge>
            @else
                <x-badge tone="success">All confirmed</x-badge>
            @endif
        </x-slot:footer>
    </x-stat-card>

    <x-stat-card label="Rooms Occupied" :value="$roomsOccupied . ' / ' . ($roomsOccupied + $roomsAvailable)"
        icon="rooms" :tone="$roomsAvailable === 0 ? 'danger' : 'default'"
        :href="auth()->user()->role === 'admin' ? route('rooms.index') : null">
        <x-slot:footer>
            @if ($roomsAvailable === 0)
                <x-badge tone="danger">No rooms free</x-badge>
            @else
                <x-badge tone="success">{{ $roomsAvailable }} available</x-badge>
            @endif
        </x-slot:footer>
    </x-stat-card>

    <x-stat-card label="Registered Patients" :value="number_format($totalPatients)" icon="patients"
        :hint="$newPatientsThisMonth . ' new this month'" :href="route('patients.index')" />

    <x-stat-card label="Outstanding Bills" icon="wallet"
        :tone="$outstandingTotalUsd > 0 ? 'warning' : 'success'"
        :hint="$outstandingTotalUsd > 0 ? 'Unpaid invoices across all types' : 'Everything is settled'">
        <x-money :usd="$outstandingTotalUsd" layout="stacked"
            :tone="$outstandingTotalUsd > 0 ? 'danger' : 'success'" class="!text-3xl" />
    </x-stat-card>
</div>

@isset($collectedUsd)
    @include('dashboard.panels._finance')
@endisset

<div class="grid grid-cols-1 xl:grid-cols-3 gap-5 mb-6">
    {{-- Today's schedule --}}
    <x-card class="xl:col-span-2" title="Today's Schedule"
        :subtitle="now()->format('l, F j, Y')">
        <x-slot:headerAction>
            <a href="{{ route('appointments.index') }}" class="link-accent text-sm">View all &rarr;</a>
        </x-slot:headerAction>

        @forelse ($todaysSchedule as $appt)
            <div class="flex items-center gap-4 py-3 border-b border-clinic-border/60 last:border-0">
                <div class="w-16 flex-shrink-0 text-center">
                    <p class="text-sm font-semibold text-clinic-heading tabular-nums">
                        {{ $appt->appointment_at->format('g:i') }}
                    </p>
                    <p class="text-[10px] uppercase text-clinic-muted">{{ $appt->appointment_at->format('A') }}</p>
                </div>

                <div class="flex-1 min-w-0">
                    <p class="font-medium text-clinic-heading truncate">{{ $appt->patient->name }}</p>
                    <p class="text-xs text-clinic-text truncate">
                        {{ $appt->doctor->name }}
                        @if ($appt->doctor->department)
                            · {{ $appt->doctor->department->name }}
                        @endif
                    </p>
                </div>

                <x-badge :status="$appt->status" class="flex-shrink-0" />

                @if (in_array($appt->status, ['pending', 'confirmed']))
                    <form action="{{ route('appointments.updateStatus', $appt) }}" method="POST"
                        class="flex-shrink-0 print:hidden">
                        @csrf @method('PATCH')
                        <input type="hidden" name="status" value="{{ $appt->status === 'pending' ? 'confirmed' : 'done' }}">
                        <button type="submit"
                            class="btn btn-sm {{ $appt->status === 'pending' ? 'btn-success' : 'btn-primary' }}">
                            {{ $appt->status === 'pending' ? 'Confirm' : 'Complete' }}
                        </button>
                    </form>
                @endif
            </div>
        @empty
            <x-empty-state icon="appointments" message="No appointments scheduled for today." />
        @endforelse
    </x-card>

    {{-- Low stock --}}
    <x-card title="Low Stock">
        <x-slot:headerAction>
            @if ($lowStockMedicines->count())
                <x-badge tone="danger">{{ $lowStockMedicines->count() }}</x-badge>
            @endif
        </x-slot:headerAction>

        @forelse ($lowStockMedicines as $med)
            <div class="flex items-center justify-between gap-3 py-2.5 border-b border-clinic-border/60 last:border-0">
                <div class="min-w-0">
                    <p class="text-sm font-medium text-clinic-heading truncate">{{ $med->name }}</p>
                    <p class="text-xs text-clinic-muted truncate">{{ $med->medicineCategory->name ?? '—' }}</p>
                </div>
                <div class="text-right flex-shrink-0">
                    <p class="text-sm font-semibold text-clinic-danger tabular-nums">
                        {{ $med->stock_qty }} {{ $med->unit }}
                    </p>
                    <p class="text-xs text-clinic-muted">min {{ $med->low_stock_threshold }}</p>
                </div>
            </div>
        @empty
            <x-empty-state icon="check" message="All medicines are sufficiently stocked." />
        @endforelse

        @if (auth()->user()->role === 'admin' && $lowStockMedicines->count())
            <a href="{{ route('medicines.index') }}" class="btn btn-secondary w-full mt-4">Manage inventory</a>
        @endif
    </x-card>
</div>

{{-- Current occupancy --}}
<x-card title="Current Room Occupancy" :subtitle="$roomsOccupied . ' of ' . ($roomsOccupied + $roomsAvailable) . ' rooms in use'">
    @if (auth()->user()->role === 'admin')
        <x-slot:headerAction>
            <a href="{{ route('rooms.index') }}" class="link-accent text-sm">Manage rooms &rarr;</a>
        </x-slot:headerAction>
    @endif

    @if ($occupiedRooms->isEmpty())
        <x-empty-state icon="rooms" message="All rooms are currently free." />
    @else
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3">
            @foreach ($occupiedRooms as $room)
                <div class="rounded-xl border border-clinic-warning/25 bg-clinic-warning-soft p-3">
                    <div class="flex items-center justify-between gap-2">
                        <p class="font-heading font-bold text-clinic-heading">Room {{ $room->room_number }}</p>
                        <span class="text-xs text-clinic-warning-text">{{ $room->roomType->name ?? '—' }}</span>
                    </div>
                    <p class="text-sm text-clinic-text mt-1 truncate">
                        {{ $room->currentPatient->name ?? 'Unassigned' }}
                    </p>
                </div>
            @endforeach
        </div>
    @endif
</x-card>
