@php
    $user = auth()->user();
    $hour = (int) now()->format('G');
    $greeting = match (true) {
        $hour < 12 => 'Good morning',
        $hour < 18 => 'Good afternoon',
        default => 'Good evening',
    };

    $subtitleByPanel = [
        'admin' => 'Clinic-wide operations, occupancy and revenue.',
        'receptionist' => "Today's schedule, room occupancy and outstanding bills.",
        'doctor' => 'Your appointments for today.',
    ];
@endphp

<x-layouts.dashboard title="Dashboard">
    <x-page-header :title="$greeting . ', ' . $user->name"
        :subtitle="$subtitleByPanel[$panel] ?? null">
        @if (in_array($user->role, ['admin', 'receptionist']))
            <x-slot:actions>
                <a href="{{ route('patients.create') }}" class="btn btn-outline-accent">
                    <x-icon name="plus" class="w-4 h-4" /> Register Patient
                </a>
                <a href="{{ route('appointments.index') }}" class="btn btn-primary">
                    <x-icon name="appointments" class="w-4 h-4" /> Appointments
                </a>
            </x-slot:actions>
        @endif
    </x-page-header>

    @include('dashboard.panels.' . $panel)
</x-layouts.dashboard>
