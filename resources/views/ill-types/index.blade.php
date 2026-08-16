<x-layouts.dashboard title="Illness Types">
    <div class="flex items-center justify-between mb-6">
        <div>
            <h2 class="text-2xl font-heading font-bold text-clinic-heading">Illness Types</h2>
            <p class="text-sm text-clinic-text mt-1">{{ $illTypes->total() }} total types</p>
        </div>
        <div class="flex gap-3">
            <a href="{{ route('ill-categories.index') }}" class="text-sm font-medium text-clinic-accent hover:underline self-center">Manage Categories</a>
            <a href="{{ route('ill-types.create') }}" class="bg-clinic-accent hover:bg-clinic-accent-hover text-white text-sm font-semibold px-4 py-2 rounded-lg">+ Add Illness Type</a>
        </div>
    </div>

    @if(session('success'))<x-alert type="success">{{ session('success') }}</x-alert>@endif
    @if(session('error'))<x-alert type="error">{{ session('error') }}</x-alert>@endif

    <div class="clinic-card overflow-hidden">
        <table class="w-full text-sm table-fixed">
            <thead>
                <tr class="bg-clinic-accent text-left text-xs uppercase tracking-wide text-white">
                    <th class="px-5 py-3 w-1/3">Name</th>
                    <th class="px-5 py-3 w-1/4">Category</th>
                    <th class="px-5 py-3 w-1/4">Price</th>
                    <th class="px-5 py-3 w-1/6 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($illTypes as $type)
                    <tr class="hover:bg-slate-50">
                        <td class="px-5 py-3 font-medium text-clinic-heading">{{ $type->name }}</td>
                        <td class="px-5 py-3 text-clinic-text">{{ $type->illCategory->name ?? '—' }}</td>
                        <td class="px-5 py-3 text-clinic-text">
                            <div>{{ number_format($type->rielValue('price_usd')) }} ៛</div>
                            <div class="text-xs text-slate-400">${{ number_format($type->price_usd, 2) }}</div>
                        </td>
                        <td class="px-5 py-3 text-right space-x-2">
                            <a href="{{ route('ill-types.edit', $type) }}" class="text-clinic-accent hover:underline">Edit</a>
                            <x-delete-form :action="route('ill-types.destroy', $type)" label="this ill type" />
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="px-5 py-8 text-center text-clinic-text">No ill types yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-4">{{ $illTypes->links() }}</div>
</x-layouts.dashboard>
