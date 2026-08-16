<x-layouts.dashboard title="Add Doctor">
    <div class="max-w-lg mx-auto">
        <h2 class="text-2xl font-heading font-bold text-clinic-heading mb-6">Add Doctor</h2>
        <form action="{{ route('doctors.store') }}" method="POST" class="clinic-card p-6 space-y-4"
            x-data="{ createLogin: {{ old('create_login') ? 'true' : 'false' }} }">
            @csrf
            <div>
                <label class="block text-sm font-medium text-clinic-heading mb-1">Full Name</label>
                <input type="text" name="name" value="{{ old('name') }}" placeholder="e.g. Dr. Sok Visal"
                       class="w-full rounded-lg border-slate-200 focus:border-clinic-accent focus:ring-clinic-accent">
                @error('name')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="block text-sm font-medium text-clinic-heading mb-1">Department</label>
                <select name="department_id" class="w-full rounded-lg border-slate-200 focus:border-clinic-accent focus:ring-clinic-accent">
                    <option value="">Select department</option>
                    @foreach($departments as $dept)
                        <option value="{{ $dept->id }}" {{ old('department_id') == $dept->id ? 'selected' : '' }}>{{ $dept->name }}</option>
                    @endforeach
                </select>
                @error('department_id')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-clinic-heading mb-1">Sex</label>
                    <select name="sex" class="w-full rounded-lg border-slate-200 focus:border-clinic-accent focus:ring-clinic-accent">
                        <option value="">—</option>
                        <option value="male" {{ old('sex') === 'male' ? 'selected' : '' }}>Male</option>
                        <option value="female" {{ old('sex') === 'female' ? 'selected' : '' }}>Female</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-clinic-heading mb-1">Skill / Specialty</label>
                    <input type="text" name="skill" value="{{ old('skill') }}" placeholder="e.g. Pediatrics"
                           class="w-full rounded-lg border-slate-200 focus:border-clinic-accent focus:ring-clinic-accent">
                </div>
            </div>
            <div>
                <label class="block text-sm font-medium text-clinic-heading mb-1">Phone</label>
                <input type="text" name="phone" value="{{ old('phone') }}" placeholder="e.g. 012 345 678"
                       class="w-full rounded-lg border-slate-200 focus:border-clinic-accent focus:ring-clinic-accent">
            </div>
            <div>
                <label class="block text-sm font-medium text-clinic-heading mb-1">Address</label>
                <textarea name="address" rows="2" placeholder="e.g. St. 210, Phnom Penh"
                          class="w-full rounded-lg border-slate-200 focus:border-clinic-accent focus:ring-clinic-accent">{{ old('address') }}</textarea>
            </div>

            {{-- Optional login account, so this doctor can sign in and see their own dashboard --}}
            <div class="pt-2 border-t border-clinic-border">
                <label class="flex items-center gap-2 text-sm font-medium text-clinic-heading">
                    <input type="checkbox" name="create_login" value="1" x-model="createLogin"
                        class="rounded border-slate-300 text-clinic-accent focus:ring-clinic-accent">
                    Create a login account for this doctor
                </label>
                <p class="text-xs text-clinic-muted mt-1">Lets them sign in and see only their own appointments and
                    patients.</p>

                <div x-show="createLogin" x-cloak class="mt-3 space-y-3">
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
                </div>
            </div>

            <div class="flex gap-3 pt-2">
                <button type="submit" class="bg-clinic-accent hover:bg-clinic-accent-hover text-white font-semibold px-5 py-2 rounded-lg">Save Doctor</button>
                <a href="{{ route('doctors.index') }}" class="px-5 py-2 rounded-lg border border-slate-200 text-clinic-text hover:bg-slate-50">Cancel</a>
            </div>
        </form>
    </div>
</x-layouts.dashboard>
