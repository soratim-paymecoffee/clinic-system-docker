<x-layouts.dashboard title="Edit Patient">
    <div class="max-w-lg mx-auto">
        <h2 class="text-2xl font-heading font-bold text-clinic-heading mb-6">Edit Patient</h2>

        <form action="{{ route('patients.update', $patient) }}" method="POST" class="clinic-card p-6 space-y-4">
            @csrf @method('PUT')

            <div>
                <label class="block text-sm font-medium text-clinic-heading mb-1">Full Name</label>
                <input type="text" name="name" value="{{ old('name', $patient->name) }}" placeholder="e.g. Sok Dara"
                       class="w-full rounded-lg border-slate-200 focus:border-clinic-accent focus:ring-clinic-accent">
                @error('name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-clinic-heading mb-1">Gender</label>
                    <select name="gender" class="w-full rounded-lg border-slate-200 focus:border-clinic-accent focus:ring-clinic-accent">
                        <option value="">—</option>
                        <option value="male" {{ old('gender', $patient->gender) === 'male' ? 'selected' : '' }}>Male</option>
                        <option value="female" {{ old('gender', $patient->gender) === 'female' ? 'selected' : '' }}>Female</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-clinic-heading mb-1">Age</label>
                    <input type="number" name="age" value="{{ old('age', $patient->age) }}" placeholder="e.g. 34"
                           class="w-full rounded-lg border-slate-200 focus:border-clinic-accent focus:ring-clinic-accent">
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium text-clinic-heading mb-1">Phone</label>
                <input type="text" name="phone" value="{{ old('phone', $patient->phone) }}" placeholder="e.g. 012 345 678"
                       class="w-full rounded-lg border-slate-200 focus:border-clinic-accent focus:ring-clinic-accent">
            </div>

            <div>
                <label class="block text-sm font-medium text-clinic-heading mb-1">Address</label>
                <textarea name="address" rows="2" placeholder="e.g. St. 210, Phnom Penh"
                          class="w-full rounded-lg border-slate-200 focus:border-clinic-accent focus:ring-clinic-accent">{{ old('address', $patient->address) }}</textarea>
            </div>

            <div class="flex gap-3 pt-2">
                <button type="submit" class="bg-clinic-accent hover:bg-clinic-accent-hover text-white font-semibold px-5 py-2 rounded-lg">
                    Update Patient
                </button>
                <a href="{{ route('patients.index') }}" class="px-5 py-2 rounded-lg border border-slate-200 text-clinic-text hover:bg-slate-50">
                    Cancel
                </a>
            </div>
        </form>
    </div>
</x-layouts.dashboard>