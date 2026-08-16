<x-layouts.dashboard title="Room Types">
    <x-page-header title="Room Types"
        :subtitle="$roomTypes->total() . ' ' . Str::plural('type', $roomTypes->total())"
        :back="route('rooms.index')" back-label="Back to Rooms">
        <x-slot:actions>
            <a href="{{ route('room-types.create') }}" class="btn btn-primary">
                <x-icon name="plus" class="w-4 h-4" /> Add Room Type
            </a>
        </x-slot:actions>
    </x-page-header>

    <x-catalog-table :items="$roomTypes" edit-route="room-types.edit" destroy-route="room-types.destroy"
        delete-label="this room type" count-label="Rooms" count-attribute="rooms_count"
        empty="No room types yet." />
</x-layouts.dashboard>
