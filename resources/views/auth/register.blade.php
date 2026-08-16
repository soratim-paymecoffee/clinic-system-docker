<x-guest-layout>
    <h2 class="text-xl font-heading font-bold text-clinic-heading mb-1">Create an account</h2>
    <p class="text-sm text-clinic-text mb-6">Sign up to get started.</p>

    <form method="POST" action="{{ route('register') }}" class="space-y-4">
        @csrf

        <div>
            <label class="block text-sm font-medium text-clinic-heading mb-1">Full Name</label>
            <input type="text" name="name" value="{{ old('name') }}" required autofocus autocomplete="name"
                   placeholder="e.g. Sok Dara"
                   class="w-full rounded-lg border-slate-200 focus:border-clinic-accent focus:ring-clinic-accent">
            <x-input-error :messages="$errors->get('name')" class="mt-1" />
        </div>

        <div>
            <label class="block text-sm font-medium text-clinic-heading mb-1">Email</label>
            <input type="email" name="email" value="{{ old('email') }}" required autocomplete="username"
                   placeholder="you@example.com"
                   class="w-full rounded-lg border-slate-200 focus:border-clinic-accent focus:ring-clinic-accent">
            <x-input-error :messages="$errors->get('email')" class="mt-1" />
        </div>

        <div>
            <label class="block text-sm font-medium text-clinic-heading mb-1">Password</label>
            <input type="password" name="password" required autocomplete="new-password"
                   placeholder="••••••••"
                   class="w-full rounded-lg border-slate-200 focus:border-clinic-accent focus:ring-clinic-accent">
            <x-input-error :messages="$errors->get('password')" class="mt-1" />
        </div>

        <div>
            <label class="block text-sm font-medium text-clinic-heading mb-1">Confirm Password</label>
            <input type="password" name="password_confirmation" required autocomplete="new-password"
                   placeholder="••••••••"
                   class="w-full rounded-lg border-slate-200 focus:border-clinic-accent focus:ring-clinic-accent">
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-1" />
        </div>

        <button type="submit"
                class="w-full bg-clinic-accent hover:bg-clinic-accent-hover text-white font-semibold py-2.5 rounded-lg">
            Create Account
        </button>

        <p class="text-sm text-clinic-text text-center pt-2">
            Already have an account?
            <a href="{{ route('login') }}" class="text-clinic-accent hover:underline">Log in</a>
        </p>
    </form>
</x-guest-layout>