<x-layouts.dashboard title="Appointments">
    <x-page-header title="Appointments"
        :subtitle="$appointments->total() . ' ' . Str::plural('appointment', $appointments->total()) . ' matching your filters'">
        <x-slot:actions>
            <a href="{{ route('appointments.index', ['today' => 1]) }}"
                class="btn {{ request()->boolean('today') ? 'btn-primary' : 'btn-secondary' }}">
                <x-icon name="clock" class="w-4 h-4" /> Today
            </a>
            <a href="{{ route('appointments.index', ['status' => 'pending']) }}"
                class="btn {{ request('status') === 'pending' ? 'btn-primary' : 'btn-secondary' }}">
                Needs confirming
            </a>
        </x-slot:actions>
    </x-page-header>

    <x-filter-bar :action="route('appointments.index')" :keys="['search', 'status', 'doctor_id', 'date', 'today']">
        <div class="w-full sm:w-64">
            <label for="search" class="clinic-label">Patient</label>
            <x-search-input id="search" name="search" :value="request('search')"
                placeholder="Name or phone…" />
        </div>

        <div>
            <label for="status" class="clinic-label">Status</label>
            <select id="status" name="status" class="clinic-input">
                <option value="">Any status</option>
                @foreach ($statuses as $status)
                    <option value="{{ $status }}" @selected(request('status') === $status)>{{ ucfirst($status) }}</option>
                @endforeach
            </select>
        </div>

        <div>
            <label for="doctor_id" class="clinic-label">Doctor</label>
            <select id="doctor_id" name="doctor_id" class="clinic-input">
                <option value="">All doctors</option>
                @foreach ($doctors as $doctor)
                    <option value="{{ $doctor->id }}" @selected(request('doctor_id') == $doctor->id)>{{ $doctor->name }}</option>
                @endforeach
            </select>
        </div>

        <div>
            <label for="date" class="clinic-label">Date</label>
            <input type="date" id="date" name="date" value="{{ request('date') }}" class="clinic-input">
        </div>
    </x-filter-bar>

    <x-table :paginator="$appointments" empty="No appointments match these filters."
        :columns="[
            ['label' => 'Patient', 'class' => 'w-1/4'],
            ['label' => 'Doctor & Department', 'class' => 'w-1/4'],
            ['label' => 'Date & Time'],
            ['label' => 'Status'],
            ['label' => 'Update', 'align' => 'right'],
        ]">
        @foreach ($appointments as $appt)
            <tr class="hover:bg-slate-50/70">
                <td class="clinic-td">
                    <a href="{{ route('patients.show', $appt->patient) }}"
                        class="font-medium text-clinic-heading hover:text-clinic-accent">
                        {{ $appt->patient->name }}
                    </a>
                    <p class="text-xs text-clinic-muted">{{ $appt->patient->phone ?? '—' }}</p>
                </td>

                <td class="clinic-td">
                    {{ $appt->doctor->name }}
                    <p class="text-xs text-clinic-muted">{{ $appt->doctor->department->name ?? '—' }}</p>
                </td>

                <td class="clinic-td">
                    <span class="font-medium text-clinic-heading">{{ $appt->appointment_at->format('M d, Y') }}</span>
                    <p class="text-xs text-clinic-muted tabular-nums">{{ $appt->appointment_at->format('g:i A') }}</p>
                </td>

                <td class="clinic-td">
                    <x-badge :status="$appt->status" />
                </td>

                <td class="clinic-td text-right print:hidden">
                    <form action="{{ route('appointments.updateStatus', $appt) }}" method="POST"
                        class="inline-flex items-center gap-2">
                        @csrf @method('PATCH')
                        <select name="status" class="clinic-input !w-auto text-xs py-1.5">
                            @foreach ($statuses as $status)
                                <option value="{{ $status }}" @selected($appt->status === $status)>{{ ucfirst($status) }}</option>
                            @endforeach
                        </select>
                        <button type="submit" class="btn btn-sm btn-primary">Save</button>
                    </form>
                </td>
            </tr>
        @endforeach
    </x-table>
</x-layouts.dashboard>
