<x-layouts.dashboard title="Doctors">
    <x-page-header title="Doctors" subtitle="Clinic physicians and specialists, grouped by department.">
        <x-slot:actions>
            <a href="{{ route('departments.index') }}" class="btn btn-secondary">
                <x-icon name="departments" class="w-4 h-4" /> Departments
            </a>
            <a href="{{ route('doctors.create') }}" class="btn btn-primary">
                <x-icon name="plus" class="w-4 h-4" /> Add Doctor
            </a>
        </x-slot:actions>
    </x-page-header>

    <x-live-search :url="route('doctors.index')" target="doctors-results"
        placeholder="Search by name, department, or skill…">
        @include('doctors._results', ['doctors' => $doctors])
    </x-live-search>
</x-layouts.dashboard>
