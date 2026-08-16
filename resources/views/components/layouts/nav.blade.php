@props([
    'pendingAppointmentsCount' => 0,
    'lowStockMedicinesCount' => 0,
])

@php
    $role = auth()->user()->role;
    $isAdmin = $role === 'admin';
    $isClinical = in_array($role, ['admin', 'receptionist', 'doctor'], true);
@endphp

<nav class="space-y-1" aria-label="Main navigation">
    <p class="px-3 text-[11px] font-bold uppercase tracking-wider text-clinic-muted">Overview</p>

    <x-nav-item :href="route('dashboard')" label="Dashboard" icon="dashboard" :patterns="['dashboard']" />

    @if ($isClinical)
        <p class="px-3 pt-4 pb-1 text-[11px] font-bold uppercase tracking-wider text-clinic-muted">Daily Care</p>

        <x-nav-item :href="route('appointments.index')" label="Appointments" icon="appointments"
            :patterns="['appointments.*']" :count="$pendingAppointmentsCount" countTone="warning" />

        <x-nav-item :href="route('patients.index')" label="Patients" icon="patients" :patterns="['patients.*']" />

        <p class="px-3 pt-4 pb-1 text-[11px] font-bold uppercase tracking-wider text-clinic-muted">Billing</p>

        <x-nav-item :href="route('ill-invoices.index')" label="Treatment Invoices" icon="invoices"
            :patterns="['ill-invoices.*']" />

        <x-nav-item :href="route('medicine-invoices.index')" label="Pharmacy Invoices" icon="medicines"
            :patterns="['medicine-invoices.*']" />

        <x-nav-item :href="route('room-invoices.index')" label="Room Invoices" icon="rooms"
            :patterns="['room-invoices.*']" />
    @endif

    @if ($isAdmin)
        <p class="px-3 pt-4 pb-1 text-[11px] font-bold uppercase tracking-wider text-clinic-muted">Management</p>

        <x-nav-item :href="route('doctors.index')" label="Doctors" icon="doctors"
            :patterns="['doctors.*', 'departments.*']" />

        <x-nav-item :href="route('rooms.index')" label="Rooms & Occupancy" icon="rooms"
            :patterns="['rooms.*', 'room-types.*']" />

        <x-nav-item :href="route('medicines.index')" label="Medicines & Stock" icon="medicines"
            :patterns="['medicines.*', 'medicine-categories.*']" :count="$lowStockMedicinesCount" countTone="danger" />

        <x-nav-item :href="route('ill-types.index')" label="Treatments & Pricing" icon="illness"
            :patterns="['ill-types.*', 'ill-categories.*']" />

        <x-nav-item :href="route('activity-log.index')" label="Activity Log" icon="activity"
            :patterns="['activity-log.*']" />

        <x-nav-item :href="route('settings.edit')" label="Settings" icon="settings"
            :patterns="['settings.*']" />
    @endif

    {{-- Booking Page is a front-desk/clinical tool for checking public bookings — not relevant to admin's own workflow. --}}
    @unless ($isAdmin)
        <p class="px-3 pt-4 pb-1 text-[11px] font-bold uppercase tracking-wider text-clinic-muted">Public</p>

        <x-nav-item :href="route('booking.create')" label="Booking Page" icon="globe" tone="highlight" target="_blank"
            rel="noopener" />
    @endunless
</nav>
