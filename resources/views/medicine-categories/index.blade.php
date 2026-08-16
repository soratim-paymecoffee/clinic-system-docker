<x-layouts.dashboard title="Medicine Categories">
    <a href="{{ route('medicines.index') }}" class="text-sm text-clinic-accent hover:underline mb-3 inline-block">← Back to Medicines</a>
    <div class="flex items-center justify-between mb-6">
        <div>
            <h2 class="text-2xl font-heading font-bold text-clinic-heading">Medicine Categories</h2>
            <p class="text-sm text-clinic-text mt-1">{{ $categories->total() }} total categories</p>
        </div>
        <a href="{{ route('medicine-categories.create') }}" class="bg-clinic-accent hover:bg-clinic-accent-hover text-white text-sm font-semibold px-4 py-2 rounded-lg">+ Add Category</a>
    </div>
    @if(session('success'))<x-alert type="success">{{ session('success') }}</x-alert>@endif
    @if(session('error'))<x-alert type="error">{{ session('error') }}</x-alert>@endif
    <div class="clinic-card overflow-hidden">
        <table class="w-full text-sm table-fixed">
            <thead>
                <tr class="bg-clinic-accent text-left text-xs uppercase tracking-wide text-white">
                    <th class="px-5 py-3 w-1/3">Name</th>
                    <th class="px-5 py-3 w-1/3">Description</th>
                    <th class="px-5 py-3 w-1/6">Medicines</th>
                    <th class="px-5 py-3 w-1/6 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($categories as $cat)
                    <tr class="hover:bg-slate-50">
                        <td class="px-5 py-3 font-medium text-clinic-heading">{{ $cat->name }}</td>
                        <td class="px-5 py-3 text-clinic-text truncate">{{ $cat->description ?? '—' }}</td>
                        <td class="px-5 py-3 text-clinic-text">{{ $cat->medicines_count }}</td>
                        <td class="px-5 py-3 text-right space-x-2">
                            <a href="{{ route('medicine-categories.edit', $cat) }}" class="text-clinic-accent hover:underline">Edit</a>
                            <x-delete-form :action="route('medicine-categories.destroy', $cat)" label="this category" />
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="px-5 py-8 text-center text-clinic-text">No categories yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-4">{{ $categories->links() }}</div>
</x-layouts.dashboard>
