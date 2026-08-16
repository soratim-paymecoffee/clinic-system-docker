<p class="text-sm text-clinic-text mb-3">
    {{ number_format($doctors->total()) }} {{ Str::plural('doctor', $doctors->total()) }}
    @if (request('search'))
        matching “{{ request('search') }}”
    @endif
</p>

<x-table :paginator="$doctors"
    :empty="request('search') ? 'No doctors match “' . request('search') . '”.' : 'No doctors added yet.'"
    :columns="[
        ['label' => 'Name', 'class' => 'w-1/5'],
        ['label' => 'Department', 'class' => 'w-1/5'],
        ['label' => 'Speciality', 'class' => 'w-1/5'],
        ['label' => 'Phone', 'class' => 'w-1/5'],
        ['label' => 'Actions', 'align' => 'right', 'class' => 'w-1/5'],
    ]">
    @foreach ($doctors as $doctor)
        <tr class="hover:bg-slate-50/70">
            <td class="clinic-td-strong">{{ $doctor->name }}</td>
            <td class="clinic-td">
                @if ($doctor->department)
                    <x-badge tone="accent">{{ $doctor->department->name }}</x-badge>
                @else
                    —
                @endif
            </td>
            <td class="clinic-td">{{ $doctor->skill ?? '—' }}</td>
            <td class="clinic-td tabular-nums">{{ $doctor->phone ?? '—' }}</td>
            <td class="clinic-td text-right print:hidden">
                <div class="inline-flex items-center gap-3">
                    <a href="{{ route('doctors.edit', $doctor) }}" class="link-accent text-sm">Edit</a>
                    <x-delete-form :action="route('doctors.destroy', $doctor)" label="this doctor" />
                </div>
            </td>
        </tr>
    @endforeach
</x-table>
