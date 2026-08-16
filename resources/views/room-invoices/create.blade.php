<x-layouts.dashboard title="New Room Invoice">
    <div class="max-w-lg mx-auto">
        <h2 class="text-2xl font-heading font-bold text-clinic-heading mb-6">New Room Invoice</h2>

        @if($rooms->isEmpty())
            <div class="clinic-card p-4 mb-4 border-l-4 border-amber-500 text-amber-700 bg-amber-50 text-sm">
                No available rooms right now — all rooms are occupied.
            </div>
        @endif

        <form action="{{ route('room-invoices.store') }}" method="POST" class="clinic-card p-6 space-y-4">
            @csrf
            <div>
                <label class="block text-sm font-medium text-clinic-heading mb-1">Patient</label>
                <select name="patient_id" class="w-full rounded-lg border-slate-200 focus:border-clinic-accent focus:ring-clinic-accent">
                    <option value="">Select patient</option>
                    @foreach($patients as $p)
                        <option value="{{ $p->id }}">{{ $p->name }} @if($p->phone) ({{ $p->phone }}) @endif</option>
                    @endforeach
                </select>
                @error('patient_id')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="block text-sm font-medium text-clinic-heading mb-1">Room</label>
                <select name="room_id" class="w-full rounded-lg border-slate-200 focus:border-clinic-accent focus:ring-clinic-accent">
                    <option value="">Select available room</option>
                    @foreach($rooms as $room)
                        <option value="{{ $room->id }}">Room {{ $room->room_number }} — {{ $room->roomType->name ?? '' }} (${{ number_format($room->price_per_day_usd, 2) }}/day)</option>
                    @endforeach
                </select>
                @error('room_id')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-clinic-heading mb-1">Start Date</label>
                    <input type="date" name="start_date" value="{{ old('start_date') }}"
                           class="w-full rounded-lg border-slate-200 focus:border-clinic-accent focus:ring-clinic-accent">
                    @error('start_date')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-clinic-heading mb-1">End Date (optional)</label>
                    <input type="date" name="end_date" value="{{ old('end_date') }}"
                           class="w-full rounded-lg border-slate-200 focus:border-clinic-accent focus:ring-clinic-accent">
                    @error('end_date')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>
            </div>
            <p class="text-xs text-clinic-text">Leave end date blank for a single-day stay. The room will be marked occupied once booked.</p>
            <div class="flex gap-3 pt-2">
                <button type="submit" class="bg-clinic-accent hover:bg-clinic-accent-hover text-white font-semibold px-5 py-2 rounded-lg">Create Invoice</button>
                <a href="{{ route('room-invoices.index') }}" class="px-5 py-2 rounded-lg border border-slate-200 text-clinic-text hover:bg-slate-50">Cancel</a>
            </div>
        </form>
    </div>
</x-layouts.dashboard>
