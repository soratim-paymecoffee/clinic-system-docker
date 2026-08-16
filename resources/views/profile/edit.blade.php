<x-layouts.dashboard title="Profile">
    <x-page-header :title="__('Profile Settings')" :subtitle="__('Manage your account details and password.')" />

    <div class="max-w-2xl space-y-5">
        <x-card>
            @include('profile.partials.update-profile-information-form')
        </x-card>

        <x-card>
            @include('profile.partials.update-password-form')
        </x-card>

        <x-card class="border-clinic-danger/30">
            @include('profile.partials.delete-user-form')
        </x-card>
    </div>
</x-layouts.dashboard>
