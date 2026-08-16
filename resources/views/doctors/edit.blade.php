<x-layouts.dashboard title="Edit Doctor">
    <div class="max-w-lg mx-auto">
        <h2 class="text-2xl font-heading font-bold text-clinic-heading mb-6">Edit Doctor</h2>
        <form action="{{ route('doctors.update', $doctor) }}" method="POST" class="clinic-card p-6 space-y-4">
            @csrf @method('PUT')
            <div>
                <label class="block text-sm font-medium text-clinic-heading mb-1">Full Name</label>
                <input type="text" name="name" value="{{ old('name', $doctor->name) }}"
                       class="w-full rounded-lg border-slate-200 focus:border-clinic-accent focus:ring-clinic-accent">
                @error('name')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="block text-sm font-medium text-clinic-heading mb-1">Department</label>
                <select name="department_id" class="w-full rounded-lg border-slate-200 focus:border-clinic-accent focus:ring-clinic-accent">
                    <option value="">Select department</option>
                    @foreach($departments as $dept)
                        <option value="{{ $dept->id }}" {{ old('department_id', $doctor->department_id) == $dept->id ? 'selected' : '' }}>{{ $dept->name }}</option>
                    @endforeach
                </select>
                @error('department_id')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-clinic-heading mb-1">Sex</label>
                    <select name="sex" class="w-full rounded-lg border-slate-200 focus:border-clinic-accent focus:ring-clinic-accent">
                        <option value="">—</option>
                        <option value="male" {{ old('sex', $doctor->sex) === 'male' ? 'selected' : '' }}>Male</option>
                        <option value="female" {{ old('sex', $doctor->sex) === 'female' ? 'selected' : '' }}>Female</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-clinic-heading mb-1">Skill / Specialty</label>
                    <input type="text" name="skill" value="{{ old('skill', $doctor->skill) }}"
                           class="w-full rounded-lg border-slate-200 focus:border-clinic-accent focus:ring-clinic-accent">
                </div>
            </div>
            <div>
                <label class="block text-sm font-medium text-clinic-heading mb-1">Phone</label>
                <input type="text" name="phone" value="{{ old('phone', $doctor->phone) }}"
                       class="w-full rounded-lg border-slate-200 focus:border-clinic-accent focus:ring-clinic-accent">
            </div>
            <div>
                <label class="block text-sm font-medium text-clinic-heading mb-1">Address</label>
                <textarea name="address" rows="2"
                          class="w-full rounded-lg border-slate-200 focus:border-clinic-accent focus:ring-clinic-accent">{{ old('address', $doctor->address) }}</textarea>
            </div>
            <div class="flex gap-3 pt-2">
                <button type="submit" class="bg-clinic-accent hover:bg-clinic-accent-hover text-white font-semibold px-5 py-2 rounded-lg">Update Doctor</button>
                <a href="{{ route('doctors.index') }}" class="px-5 py-2 rounded-lg border border-slate-200 text-clinic-text hover:bg-slate-50">Cancel</a>
            </div>
        </form>

        {{-- Login account: lets this doctor sign in and see their own dashboard --}}
        <div class="clinic-card p-6 mt-4">
            <h3 class="font-heading font-semibold text-clinic-heading mb-1">Login Account</h3>
            @if ($doctor->user)
                <p class="text-sm text-clinic-text">
                    Linked to <span class="font-medium text-clinic-heading">{{ $doctor->user->email }}</span>.
                    This doctor can sign in and see only their own appointments and patients.
                </p>
            @else
                <p class="text-sm text-clinic-text mb-4">
                    This doctor doesn't have a login yet — they can't sign in to see their own dashboard.
                </p>
                <form action="{{ route('doctors.createLogin', $doctor) }}" method="POST" class="space-y-3">
                    @csrf
                    <div>
                        <label class="block text-sm font-medium text-clinic-heading mb-1">Login Email</label>
                        <input type="email" name="email" value="{{ old('email') }}" placeholder="doctor@greatdocclinic.com"
                               class="w-full rounded-lg border-slate-200 focus:border-clinic-accent focus:ring-clinic-accent">
                        @error('email')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-clinic-heading mb-1">Temporary Password</label>
                        <input type="password" name="password" placeholder="Min. 8 characters"
                               class="w-full rounded-lg border-slate-200 focus:border-clinic-accent focus:ring-clinic-accent">
                        @error('password')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                    </div>
                    <button type="submit" class="bg-clinic-accent hover:bg-clinic-accent-hover text-white font-semibold px-5 py-2 rounded-lg">
                        Create Login
                    </button>
                </form>
            @endif
        </div>
    </div>
</x-layouts.dashboard>
