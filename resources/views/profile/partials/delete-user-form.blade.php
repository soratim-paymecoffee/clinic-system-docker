<section x-data="{ confirming: {{ $errors->userDeletion->isNotEmpty() ? 'true' : 'false' }} }">
    <header>
        <h2 class="font-heading font-semibold text-clinic-danger-text">{{ __('Delete Account') }}</h2>
        <p class="mt-1 text-sm text-clinic-text">
            {{ __('Permanently delete your staff account. This cannot be undone.') }}
        </p>
    </header>

    <button type="button" @click="confirming = true" class="btn btn-danger mt-5">
        {{ __('Delete account') }}
    </button>

    <div x-show="confirming" x-cloak class="fixed inset-0 z-[60] flex items-center justify-center px-6"
        @keydown.escape.window="confirming = false" role="dialog" aria-modal="true">

        <div x-show="confirming" x-transition.opacity @click="confirming = false"
            class="absolute inset-0 bg-slate-900/50"></div>

        <form method="post" action="{{ route('profile.destroy') }}" x-show="confirming" x-transition
            class="relative clinic-card shadow-card-hover w-full max-w-md p-6">
            @csrf
            @method('delete')

            <h2 class="text-lg font-heading font-semibold text-clinic-heading">
                {{ __('Delete your account?') }}
            </h2>

            <p class="mt-2 text-sm text-clinic-text">
                {{ __('All of your account data will be permanently removed. Enter your password to confirm.') }}
            </p>

            <div class="mt-5">
                <label for="password" class="clinic-label">{{ __('Password') }}</label>
                <input id="password" name="password" type="password" class="clinic-input"
                    placeholder="{{ __('Password') }}" autocomplete="current-password">
                <x-input-error :messages="$errors->userDeletion->get('password')" class="mt-2" />
            </div>

            <div class="mt-6 flex justify-end gap-3">
                <button type="button" @click="confirming = false" class="btn btn-secondary">
                    {{ __('Cancel') }}
                </button>
                <button type="submit" class="btn btn-danger">
                    {{ __('Delete account') }}
                </button>
            </div>
        </form>
    </div>
</section>
