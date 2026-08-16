<x-layouts.dashboard title="Add Category">
    <div class="max-w-lg mx-auto">
        <h2 class="text-2xl font-heading font-bold text-clinic-heading mb-6">Add Illness Category</h2>
        <form action="{{ route('ill-categories.store') }}" method="POST" class="clinic-card p-6 space-y-4">
            @csrf
            <div>
                <label class="block text-sm font-medium text-clinic-heading mb-1">Name</label>
                <input type="text" name="name" value="{{ old('name') }}" placeholder="e.g. Respiratory"
                       class="w-full rounded-lg border-slate-200 focus:border-clinic-accent focus:ring-clinic-accent">
                @error('name')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="block text-sm font-medium text-clinic-heading mb-1">Description</label>
                <textarea name="description" rows="3" placeholder="e.g. Illnesses related to breathing and lungs"
                          class="w-full rounded-lg border-slate-200 focus:border-clinic-accent focus:ring-clinic-accent">{{ old('description') }}</textarea>
            </div>
            <div class="flex gap-3 pt-2">
                <button type="submit" class="bg-clinic-accent hover:bg-clinic-accent-hover text-white font-semibold px-5 py-2 rounded-lg">Save</button>
                <a href="{{ route('ill-categories.index') }}" class="px-5 py-2 rounded-lg border border-slate-200 text-clinic-text hover:bg-slate-50">Cancel</a>
            </div>
        </form>
    </div>
</x-layouts.dashboard>
