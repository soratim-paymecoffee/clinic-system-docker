<x-layouts.dashboard title="Add Room">
    <div class="max-w-lg mx-auto">
        <h2 class="text-2xl font-heading font-bold text-clinic-heading mb-6">Add Room</h2>
        <form action="{{ route('rooms.store') }}" method="POST" class="clinic-card p-6 space-y-4">
            @csrf
            <div>
                <label class="block text-sm font-medium text-clinic-heading mb-1">Room Number</label>
                <input type="text" name="room_number" value="{{ old('room_number') }}" placeholder="e.g. 101"
                       class="w-full rounded-lg border-slate-200 focus:border-clinic-accent focus:ring-clinic-accent">
                @error('room_number')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="block text-sm font-medium text-clinic-heading mb-1">Room Type</label>
                <select name="room_type_id" class="w-full rounded-lg border-slate-200 focus:border-clinic-accent focus:ring-clinic-accent">
                    <option value="">Select type</option>
                    @foreach($roomTypes as $type)
                        <option value="{{ $type->id }}" {{ old('room_type_id') == $type->id ? 'selected' : '' }}>{{ $type->name }}</option>
                    @endforeach
                </select>
                @error('room_type_id')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="block text-sm font-medium text-clinic-heading mb-1">Price per Day (USD)</label>
                <input type="number" step="0.01" name="price_per_day_usd" value="{{ old('price_per_day_usd') }}" placeholder="e.g. 15.00"
                       class="w-full rounded-lg border-slate-200 focus:border-clinic-accent focus:ring-clinic-accent">
                @error('price_per_day_usd')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="block text-sm font-medium text-clinic-heading mb-1">Status</label>
                <select name="status" class="w-full rounded-lg border-slate-200 focus:border-clinic-accent focus:ring-clinic-accent">
                    <option value="available" {{ old('status') === 'available' ? 'selected' : '' }}>Available</option>
                    <option value="occupied" {{ old('status') === 'occupied' ? 'selected' : '' }}>Occupied</option>
                </select>
            </div>
            <div class="flex gap-3 pt-2">
                <button type="submit" class="bg-clinic-accent hover:bg-clinic-accent-hover text-white font-semibold px-5 py-2 rounded-lg">Save Room</button>
                <a href="{{ route('rooms.index') }}" class="px-5 py-2 rounded-lg border border-slate-200 text-clinic-text hover:bg-slate-50">Cancel</a>
            </div>
        </form>
    </div>
</x-layouts.dashboard>
