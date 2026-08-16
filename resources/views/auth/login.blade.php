<x-guest-layout>
    <h2 class="text-xl font-heading font-bold text-clinic-heading mb-1">Welcome back</h2>
    <p class="text-sm text-clinic-text mb-6">Log in to access your dashboard.</p>

    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" class="space-y-4">
        @csrf

        <div>
            <label class="block text-sm font-medium text-clinic-heading mb-1">Email</label>
            <input type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username"
                   placeholder="you@example.com"
                   class="w-full rounded-lg border-slate-200 focus:border-clinic-accent focus:ring-clinic-accent">
            <x-input-error :messages="$errors->get('email')" class="mt-1" />
        </div>

        <div>
            <label class="block text-sm font-medium text-clinic-heading mb-1">Password</label>
            <input type="password" name="password" required autocomplete="current-password"
                   placeholder="••••••••"
                   class="w-full rounded-lg border-slate-200 focus:border-clinic-accent focus:ring-clinic-accent">
            <x-input-error :messages="$errors->get('password')" class="mt-1" />
        </div>

        <label class="flex items-center gap-2 text-sm text-clinic-text">
            <input type="checkbox" name="remember" class="rounded border-slate-300 text-clinic-accent focus:ring-clinic-accent">
            Remember me
        </label>

        <button type="submit"
                class="w-full bg-clinic-accent hover:bg-clinic-accent-hover text-white font-semibold py-2.5 rounded-lg">
            Log In
        </button>

        <div class="flex items-center justify-between text-sm pt-2">
            @if (Route::has('password.request'))
                <a href="{{ route('password.request') }}" class="text-clinic-accent hover:underline">Forgot password?</a>
            @endif

            @if (Route::has('register'))
                <a href="{{ route('register') }}" class="text-clinic-text hover:text-clinic-accent">Create an account</a>
            @endif
        </div>
    </form>
</x-guest-layout>