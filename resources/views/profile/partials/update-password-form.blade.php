<section>
    <header>
        <h2 class="font-heading font-semibold text-clinic-heading">{{ __('Update Password') }}</h2>
        <p class="mt-1 text-sm text-clinic-text">
            {{ __('Use a long, random password to keep patient records secure.') }}
        </p>
    </header>

    <form method="post" action="{{ route('password.update') }}" class="mt-6 space-y-5">
        @csrf
        @method('put')

        <div>
            <label for="update_password_current_password" class="clinic-label">{{ __('Current Password') }}</label>
            <input id="update_password_current_password" name="current_password" type="password" class="clinic-input"
                autocomplete="current-password">
            <x-input-error :messages="$errors->updatePassword->get('current_password')" class="mt-2" />
        </div>

        <div>
            <label for="update_password_password" class="clinic-label">{{ __('New Password') }}</label>
            <input id="update_password_password" name="password" type="password" class="clinic-input"
                autocomplete="new-password">
            <x-input-error :messages="$errors->updatePassword->get('password')" class="mt-2" />
        </div>

        <div>
            <label for="update_password_password_confirmation" class="clinic-label">{{ __('Confirm Password') }}</label>
            <input id="update_password_password_confirmation" name="password_confirmation" type="password"
                class="clinic-input" autocomplete="new-password">
            <x-input-error :messages="$errors->updatePassword->get('password_confirmation')" class="mt-2" />
        </div>

        <div class="flex items-center gap-4">
            <button type="submit" class="btn btn-primary">{{ __('Update password') }}</button>

            @if (session('status') === 'password-updated')
                <p x-data="{ show: true }" x-show="show" x-transition x-init="setTimeout(() => show = false, 2500)"
                    class="text-sm font-medium text-clinic-success-text">{{ __('Saved.') }}</p>
            @endif
        </div>
    </form>
</section>
