<x-layouts.dashboard title="Patients">
    <x-page-header title="Patients" subtitle="Search the register, or add a new patient record.">
        @if (in_array(auth()->user()->role, ['admin', 'receptionist']))
            <x-slot:actions>
                <a href="{{ route('patients.create') }}" class="btn btn-primary">
                    <x-icon name="plus" class="w-4 h-4" /> Add Patient
                </a>
            </x-slot:actions>
        @endif
    </x-page-header>

    <x-live-search :url="route('patients.index')" target="patients-results"
        placeholder="Search by name or phone…">
        @include('patients._results', ['patients' => $patients])
    </x-live-search>
</x-layouts.dashboard>
