<x-layouts.dashboard title="Activity Log">
    <div class="mb-6">
        <h2 class="text-2xl font-heading font-bold text-clinic-heading">Activity Log</h2>
        <p class="text-sm text-clinic-text mt-1">{{ $logs->total() }} recorded actions</p>
    </div>

    <div class="clinic-card overflow-hidden">
        <table class="w-full text-sm table-fixed">
            <thead>
                <tr class="bg-clinic-accent text-left text-xs uppercase tracking-wide text-white">
                    <th class="px-5 py-3 w-1/5">When</th>
                    <th class="px-5 py-3 w-1/5">Staff</th>
                    <th class="px-5 py-3 w-1/6">Action</th>
                    <th class="px-5 py-3 w-2/5">Record</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($logs as $log)
                    <tr class="hover:bg-slate-50">
                        <td class="px-5 py-3 text-clinic-text">{{ $log->created_at->format('M d, Y g:i A') }}</td>
                        <td class="px-5 py-3 font-medium text-clinic-heading">{{ $log->user->name ?? 'Unknown' }}</td>
                        <td class="px-5 py-3">
                            <span class="text-xs px-2 py-1 rounded-full capitalize {{ match($log->action) {
                                'created' => 'bg-emerald-100 text-emerald-700',
                                'updated' => 'bg-sky-100 text-sky-700',
                                'deleted' => 'bg-red-100 text-red-700',
                            } }}">
                                {{ $log->action }}
                            </span>
                        </td>
                        <td class="px-5 py-3 text-clinic-text">{{ $log->subject_label }}</td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="px-5 py-8 text-center text-clinic-text">No activity recorded yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-4">{{ $logs->links() }}</div>
</x-layouts.dashboard>
