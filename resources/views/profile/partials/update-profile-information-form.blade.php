<section>
    <header>
        <h2 class="font-heading font-semibold text-clinic-heading">{{ __('Profile Information') }}</h2>
        <p class="mt-1 text-sm text-clinic-text">
            {{ __("Update your account's name and email address.") }}
        </p>
    </header>

    <form id="send-verification" method="post" action="{{ route('verification.send') }}">
        @csrf
    </form>

    <form method="post" action="{{ route('profile.update') }}" class="mt-6 space-y-5">
        @csrf
        @method('patch')

        <div>
            <label for="name" class="clinic-label">{{ __('Name') }}</label>
            <input id="name" name="name" type="text" class="clinic-input" value="{{ old('name', $user->name) }}"
                required autofocus autocomplete="name">
            <x-input-error class="mt-2" :messages="$errors->get('name')" />
        </div>

        <div>
            <label for="email" class="clinic-label">{{ __('Email') }}</label>
            <input id="email" name="email" type="email" class="clinic-input" value="{{ old('email', $user->email) }}"
                required autocomplete="username">
            <x-input-error class="mt-2" :messages="$errors->get('email')" />

            @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                <p class="text-sm mt-2 text-clinic-text">
                    {{ __('Your email address is unverified.') }}
                    <button form="send-verification" class="link-accent">
                        {{ __('Re-send the verification email.') }}
                    </button>
                </p>

                @if (session('status') === 'verification-link-sent')
                    <p class="mt-2 text-sm font-medium text-clinic-success-text">
                        {{ __('A new verification link has been sent to your email address.') }}
                    </p>
                @endif
            @endif
        </div>

        <div class="flex items-center gap-4">
            <button type="submit" class="btn btn-primary">{{ __('Save changes') }}</button>

            @if (session('status') === 'profile-updated')
                <p x-data="{ show: true }" x-show="show" x-transition x-init="setTimeout(() => show = false, 2500)"
                    class="text-sm font-medium text-clinic-success-text">{{ __('Saved.') }}</p>
            @endif
        </div>
    </form>
</section>
