<x-layouts.dashboard title="Medicines">
    <x-page-header title="Medicines &amp; Stock" subtitle="Pharmacy inventory, pricing and low-stock levels.">
        <x-slot:actions>
            <a href="{{ route('medicine-categories.index') }}" class="btn btn-secondary">Categories</a>
            <a href="{{ route('medicines.create') }}" class="btn btn-primary">
                <x-icon name="plus" class="w-4 h-4" /> Add Medicine
            </a>
        </x-slot:actions>
    </x-page-header>

    <x-live-search :url="route('medicines.index')" target="medicines-results"
        placeholder="Search by name or category…">
        @include('medicines._results', ['medicines' => $medicines])
    </x-live-search>
</x-layouts.dashboard>
