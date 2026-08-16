<x-layouts.dashboard title="Departments">
    <x-page-header title="Departments"
        :subtitle="$departments->total() . ' ' . Str::plural('department', $departments->total())"
        :back="route('doctors.index')" back-label="Back to Doctors">
        <x-slot:actions>
            <a href="{{ route('departments.create') }}" class="btn btn-primary">
                <x-icon name="plus" class="w-4 h-4" /> Add Department
            </a>
        </x-slot:actions>
    </x-page-header>

    <x-catalog-table :items="$departments" edit-route="departments.edit" destroy-route="departments.destroy"
        delete-label="this department" count-label="Doctors" count-attribute="doctors_count"
        empty="No departments yet." />
</x-layouts.dashboard>
