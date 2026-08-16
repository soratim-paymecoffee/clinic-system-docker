<x-layouts.dashboard title="Rooms">
    @php $emergencyType = $roomTypes->firstWhere('name', 'Emergency'); @endphp

    <x-page-header title="Rooms &amp; Occupancy"
        :subtitle="$rooms->total() . ' ' . Str::plural('room', $rooms->total()) . ' matching your filters'">
        <x-slot:actions>
            <a href="{{ route('room-types.index') }}" class="btn btn-secondary">Room Types</a>
            <a href="{{ route('rooms.create') }}" class="btn btn-primary">
                <x-icon name="plus" class="w-4 h-4" /> Add Room
            </a>
        </x-slot:actions>
    </x-page-header>

    <x-filter-bar :action="route('rooms.index')" :keys="['room_type_id', 'status']">
        <div>
            <label for="room_type_id" class="clinic-label">Room Type</label>
            <select id="room_type_id" name="room_type_id" class="clinic-input">
                <option value="">All types</option>
                @foreach ($roomTypes as $rt)
                    <option value="{{ $rt->id }}" @selected(request('room_type_id') == $rt->id)>{{ $rt->name }}</option>
                @endforeach
            </select>
        </div>

        <div>
            <label for="status" class="clinic-label">Status</label>
            <select id="status" name="status" class="clinic-input">
                <option value="">Any status</option>
                <option value="available" @selected(request('status') === 'available')>Available</option>
                <option value="occupied" @selected(request('status') === 'occupied')>Occupied</option>
            </select>
        </div>

        <x-slot:extra>
            @if ($emergencyType)
                <a href="{{ route('rooms.index', ['room_type_id' => $emergencyType->id]) }}"
                    class="btn {{ request('room_type_id') == $emergencyType->id ? 'btn-danger' : 'btn-secondary !text-clinic-danger-text !border-clinic-danger/30' }}">
                    <x-icon name="warning" class="w-4 h-4" /> Emergency only
                </a>
            @endif
        </x-slot:extra>
    </x-filter-bar>

    <x-table :paginator="$rooms" empty="No rooms match these filters."
        :columns="[
            ['label' => 'Room No.'],
            ['label' => 'Type'],
            ['label' => 'Price / Day'],
            ['label' => 'Status'],
            ['label' => 'Occupied By'],
            ['label' => 'Actions', 'align' => 'right'],
        ]">
        @foreach ($rooms as $room)
            <tr class="hover:bg-slate-50/70">
                <td class="clinic-td-strong">{{ $room->room_number }}</td>
                <td class="clinic-td">{{ $room->roomType->name ?? '—' }}</td>
                <td class="clinic-td">
                    <x-money :usd="$room->price_per_day_usd" />
                </td>
                <td class="clinic-td">
                    <x-badge :status="$room->status" />
                </td>
                <td class="clinic-td">
                    @if ($room->currentPatient)
                        <a href="{{ route('patients.show', $room->currentPatient) }}" class="link-accent">
                            {{ $room->currentPatient->name }}
                        </a>
                    @else
                        <span class="text-clinic-muted">—</span>
                    @endif
                </td>
                <td class="clinic-td text-right print:hidden">
                    <div class="inline-flex items-center gap-3">
                        @if ($room->status === 'occupied')
                            <form action="{{ route('rooms.checkOut', $room) }}" method="POST" class="inline">
                                @csrf @method('PATCH')
                                <button type="submit"
                                    class="text-sm font-medium text-clinic-warning-text hover:underline">
                                    Check out
                                </button>
                            </form>
                        @endif
                        <a href="{{ route('rooms.edit', $room) }}" class="link-accent text-sm">Edit</a>
                        <x-delete-form :action="route('rooms.destroy', $room)" label="this room" />
                    </div>
                </td>
            </tr>
        @endforeach
    </x-table>
</x-layouts.dashboard>
