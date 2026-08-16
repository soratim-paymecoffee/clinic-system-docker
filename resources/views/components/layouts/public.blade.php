<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" type="image/png" href="{{ asset('images/favicon.png') }}">
    <title>{{ $title ?? 'GreatDoc Clinic' }} · GreatDoc Clinic</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="antialiased bg-clinic-bg min-h-screen flex flex-col">

    {{-- Public nav --}}
    <header class="bg-clinic-surface/95 backdrop-blur border-b border-clinic-border sticky top-0 z-40"
        x-data="{ mobileOpen: false }">
        <div class="max-w-6xl mx-auto px-6 py-4 flex items-center justify-between">
            <a href="{{ route('home') }}" class="flex items-center gap-2 text-xl font-heading font-bold text-clinic-heading">
                <span class="w-9 h-9 rounded-xl bg-clinic-accent flex items-center justify-center text-white shadow-accent">
                    <x-icon name="illness" class="w-5 h-5" />
                </span>
                GreatDoc<span class="text-clinic-accent">Clinic</span>
            </a>

            {{-- Desktop nav --}}
            <nav class="hidden md:flex items-center gap-7" aria-label="Primary">
                <a href="{{ route('home') }}#home" class="text-sm font-medium text-clinic-text hover:text-clinic-accent">Home</a>
                <a href="{{ route('home') }}#about" class="text-sm font-medium text-clinic-text hover:text-clinic-accent">About</a>
                <a href="{{ route('home') }}#services" class="text-sm font-medium text-clinic-text hover:text-clinic-accent">Services</a>
                <a href="{{ route('home') }}#doctors" class="text-sm font-medium text-clinic-text hover:text-clinic-accent">Doctors</a>
                <a href="{{ route('home') }}#contact" class="text-sm font-medium text-clinic-text hover:text-clinic-accent">Contact</a>
            </nav>

            <div class="hidden md:flex items-center gap-3">
                @auth
                    <a href="{{ route('dashboard') }}"
                        class="text-sm font-medium text-clinic-text hover:text-clinic-accent">Dashboard</a>
                @else
                    <a href="{{ route('login') }}"
                        class="text-sm font-medium text-clinic-text hover:text-clinic-accent">Login</a>
                @endauth
                <a href="{{ route('booking.create') }}"
                    class="bg-clinic-accent hover:bg-clinic-accent-hover text-white text-sm font-semibold px-4 py-2 rounded-lg">
                    Book Appointment
                </a>
            </div>

            {{-- Mobile toggle --}}
            <button type="button" @click="mobileOpen = !mobileOpen"
                class="md:hidden w-10 h-10 flex items-center justify-center rounded-lg text-clinic-heading hover:bg-clinic-bg"
                aria-label="Toggle navigation menu" :aria-expanded="mobileOpen.toString()">
                <x-icon name="menu" class="w-6 h-6" x-show="!mobileOpen" />
                <x-icon name="close" class="w-6 h-6" x-show="mobileOpen" x-cloak />
            </button>
        </div>

        {{-- Mobile menu --}}
        <div class="md:hidden border-t border-clinic-border bg-clinic-surface" x-show="mobileOpen" x-cloak
            @click.outside="mobileOpen = false">
            <nav class="px-6 py-4 flex flex-col gap-3" aria-label="Primary mobile">
                <a href="{{ route('home') }}#home" class="text-sm font-medium text-clinic-text hover:text-clinic-accent">Home</a>
                <a href="{{ route('home') }}#about" class="text-sm font-medium text-clinic-text hover:text-clinic-accent">About</a>
                <a href="{{ route('home') }}#services" class="text-sm font-medium text-clinic-text hover:text-clinic-accent">Services</a>
                <a href="{{ route('home') }}#doctors" class="text-sm font-medium text-clinic-text hover:text-clinic-accent">Doctors</a>
                <a href="{{ route('home') }}#contact" class="text-sm font-medium text-clinic-text hover:text-clinic-accent">Contact</a>
                <div class="border-t border-clinic-border pt-3 flex flex-col gap-3">
                    @auth
                        <a href="{{ route('dashboard') }}" class="text-sm font-medium text-clinic-text hover:text-clinic-accent">Dashboard</a>
                    @else
                        <a href="{{ route('login') }}" class="text-sm font-medium text-clinic-text hover:text-clinic-accent">Login</a>
                    @endauth
                    <a href="{{ route('booking.create') }}"
                        class="bg-clinic-accent hover:bg-clinic-accent-hover text-white text-sm font-semibold px-4 py-2.5 rounded-lg text-center">
                        Book Appointment
                    </a>
                </div>
            </nav>
        </div>
    </header>

    <main class="px-6 py-10 flex-1">
        {{ $slot }}
    </main>

    {{-- Footer --}}
    <footer class="bg-clinic-surface border-t border-clinic-border mt-10">
        <div class="max-w-6xl mx-auto px-6 py-12 grid sm:grid-cols-2 md:grid-cols-4 gap-8">
            <div>
                <a href="{{ route('home') }}" class="flex items-center gap-2 text-lg font-heading font-bold text-clinic-heading mb-3">
                    <span class="w-8 h-8 rounded-lg bg-clinic-accent flex items-center justify-center text-white">
                        <x-icon name="illness" class="w-4 h-4" />
                    </span>
                    GreatDoc<span class="text-clinic-accent">Clinic</span>
                </a>
                <p class="text-sm text-clinic-text">Quality healthcare, simplified — from booking to treatment, all in one place.</p>
            </div>

            <div>
                <p class="text-xs font-bold uppercase tracking-wider text-clinic-muted mb-3">Quick Links</p>
                <ul class="space-y-2 text-sm">
                    <li><a href="{{ route('home') }}#about" class="text-clinic-text hover:text-clinic-accent">About Us</a></li>
                    <li><a href="{{ route('home') }}#services" class="text-clinic-text hover:text-clinic-accent">Services</a></li>
                    <li><a href="{{ route('home') }}#doctors" class="text-clinic-text hover:text-clinic-accent">Our Doctors</a></li>
                    <li><a href="{{ route('booking.create') }}" class="text-clinic-text hover:text-clinic-accent">Book Appointment</a></li>
                </ul>
            </div>

            <div>
                <p class="text-xs font-bold uppercase tracking-wider text-clinic-muted mb-3">Contact</p>
                <ul class="space-y-2 text-sm text-clinic-text">
                    <li>123 Wellness Avenue, Phnom Penh</li>
                    <li>+855 (0)23 456 789</li>
                    <li>contact@greatdocclinic.com</li>
                    <li>Mon–Sat, 7:00 AM – 8:00 PM</li>
                </ul>
            </div>

            <div>
                <p class="text-xs font-bold uppercase tracking-wider text-clinic-muted mb-3">Account</p>
                <ul class="space-y-2 text-sm">
                    <li><a href="{{ route('login') }}" class="text-clinic-text hover:text-clinic-accent">Login</a></li>
                </ul>
            </div>
        </div>

        <div class="border-t border-clinic-border">
            <div class="max-w-6xl mx-auto px-6 py-5 flex flex-col sm:flex-row gap-3 items-center justify-between text-xs text-clinic-muted">
                <p>&copy; {{ date('Y') }} GreatDoc Clinic. All rights reserved.</p>
                <a href="{{ route('booking.create') }}" class="text-clinic-accent font-medium hover:underline">Book an Appointment →</a>
            </div>
        </div>
    </footer>

</body>

</html>
