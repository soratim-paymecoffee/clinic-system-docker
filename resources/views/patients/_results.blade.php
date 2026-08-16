@php
    $canEdit = in_array(auth()->user()->role, ['admin', 'receptionist'], true);
    $isAdmin = auth()->user()->role === 'admin';
@endphp

<p class="text-sm text-clinic-text mb-3">
    {{ number_format($patients->total()) }} {{ Str::plural('patient', $patients->total()) }}
    @if (request('search'))
        matching “{{ request('search') }}”
    @endif
</p>

<x-table :paginator="$patients"
    :empty="request('search') ? 'No patients match “' . request('search') . '”.' : 'No patients registered yet.'"
    :columns="[
        ['label' => 'Name', 'class' => 'w-1/4'],
        ['label' => 'Gender'],
        ['label' => 'Age'],
        ['label' => 'Phone'],
        ['label' => 'Registered'],
        ['label' => 'Actions', 'align' => 'right'],
    ]">
    @foreach ($patients as $patient)
        <tr class="hover:bg-slate-50/70">
            <td class="clinic-td">
                <a href="{{ route('patients.show', $patient) }}"
                    class="font-medium text-clinic-heading hover:text-clinic-accent">
                    {{ $patient->name }}
                </a>
            </td>
            <td class="clinic-td capitalize">{{ $patient->gender ?? '—' }}</td>
            <td class="clinic-td tabular-nums">{{ $patient->age ?? '—' }}</td>
            <td class="clinic-td tabular-nums">{{ $patient->phone ?? '—' }}</td>
            <td class="clinic-td">
                {{ $patient->registered_date?->format('M d, Y') ?? '—' }}
                <p class="text-xs text-clinic-muted">{{ $patient->registered_date?->format('g:i A') }}</p>
            </td>
            <td class="clinic-td text-right print:hidden">
                <div class="inline-flex items-center gap-3">
                    <a href="{{ route('patients.show', $patient) }}" class="link-accent text-sm">View</a>
                    @if ($canEdit)
                        <a href="{{ route('patients.edit', $patient) }}" class="link-accent text-sm">Edit</a>
                    @endif
                    @if ($isAdmin)
                        <x-delete-form :action="route('patients.destroy', $patient)" label="this patient" />
                    @endif
                </div>
            </td>
        </tr>
    @endforeach
</x-table>
