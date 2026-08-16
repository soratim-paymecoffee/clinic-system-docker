<!DOCTYPE html>
<html lang="en" class="h-full">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="icon" type="image/png" href="{{ asset('images/clinic-logo.ico') }}">
    <title>{{ $title ?? 'GreatDoc Clinic' }} · GreatDoc Clinic</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700|plus-jakarta-sans:600,700,800&display=swap"
        rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="h-full bg-clinic-bg">

    {{-- `sidebarOpen` drives the mobile drawer only; the desktop sidebar is always visible. --}}
    <div class="min-h-full lg:flex" x-data="{ sidebarOpen: false }" @keydown.escape.window="sidebarOpen = false">

        {{-- ===== Desktop sidebar ===== --}}
        <aside
            class="hidden lg:flex lg:flex-col w-64 flex-shrink-0 bg-clinic-surface border-r border-clinic-border
                   sticky top-0 h-screen print:hidden">
            <div class="p-4 flex-shrink-0">
                <x-layouts.brand />
            </div>

            {{-- Nav scrolls independently so a long menu never pushes the logout button off-screen. --}}
            <div class="flex-1 overflow-y-auto px-4 pb-4">
                <x-layouts.nav :pendingAppointmentsCount="$pendingAppointmentsCount"
                    :lowStockMedicinesCount="$lowStockMedicinesCount" />
            </div>

            <div class="p-4 border-t border-clinic-border flex-shrink-0">
                <x-layouts.logout-button />
            </div>
        </aside>

        {{-- ===== Mobile drawer ===== --}}
        <div x-show="sidebarOpen" x-cloak class="fixed inset-0 z-50 lg:hidden" role="dialog" aria-modal="true">
            <div x-show="sidebarOpen" x-transition.opacity @click="sidebarOpen = false"
                class="absolute inset-0 bg-slate-900/50"></div>

            <div x-show="sidebarOpen" x-transition:enter="transition ease-out duration-200"
                x-transition:enter-start="-translate-x-full" x-transition:enter-end="translate-x-0"
                x-transition:leave="transition ease-in duration-150" x-transition:leave-start="translate-x-0"
                x-transition:leave-end="-translate-x-full"
                class="relative flex flex-col w-72 max-w-[85%] h-full bg-clinic-surface shadow-xl">

                <div class="p-4 flex items-center justify-between flex-shrink-0">
                    <x-layouts.brand />
                    <button type="button" @click="sidebarOpen = false" aria-label="Close menu"
                        class="p-2 -mr-2 rounded-lg text-clinic-text hover:bg-slate-100">
                        <x-icon name="close" class="w-5 h-5" />
                    </button>
                </div>

                <div class="flex-1 overflow-y-auto px-4 pb-4">
                    <x-layouts.nav :pendingAppointmentsCount="$pendingAppointmentsCount"
                        :lowStockMedicinesCount="$lowStockMedicinesCount" />
                </div>

                <div class="p-4 border-t border-clinic-border flex-shrink-0">
                    <x-layouts.logout-button />
                </div>
            </div>
        </div>

        {{-- ===== Main column ===== --}}
        <div class="flex-1 flex flex-col min-w-0">

            <header
                class="sticky top-0 z-30 bg-clinic-surface/95 backdrop-blur border-b border-clinic-border
                       px-4 sm:px-6 py-3 flex items-center gap-4 print:hidden">

                <button type="button" @click="sidebarOpen = true" aria-label="Open menu"
                    class="lg:hidden p-2 -ml-2 rounded-lg text-clinic-text hover:bg-slate-100">
                    <x-icon name="menu" class="w-5 h-5" />
                </button>

                <span class="lg:hidden font-heading font-bold text-clinic-heading truncate">
                    {{ $title ?? 'Dashboard' }}
                </span>

                <div
                    class="hidden md:flex items-center gap-2 text-xs bg-clinic-accent-soft px-3 py-1.5 rounded-xl border border-clinic-accent/15">
                    <x-icon name="dollar" class="w-3.5 h-3.5 text-clinic-accent" />
                    <span class="text-clinic-text">Exchange rate</span>
                    <span class="font-semibold text-clinic-accent-hover tabular-nums">
                        $1 = {{ number_format(\App\Models\Setting::get('exchange_rate_riel', config('clinic.exchange_rate_riel'))) }} ៛
                    </span>
                </div>

                {{-- User menu --}}
                <div class="ml-auto relative" x-data="{ open: false }" @click.outside="open = false">
                    <button type="button" @click="open = !open"
                        class="flex items-center gap-3 pl-2 pr-1 py-1 rounded-xl hover:bg-slate-100 transition-colors"
                        :aria-expanded="open">
                        <div
                            class="w-9 h-9 rounded-full bg-clinic-accent text-white flex items-center justify-center font-semibold text-sm flex-shrink-0">
                            {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                        </div>
                        <div class="hidden sm:block text-sm text-left">
                            <p class="font-semibold text-clinic-heading leading-tight">{{ auth()->user()->name }}</p>
                            <p class="text-xs text-clinic-muted capitalize">{{ auth()->user()->role }}</p>
                        </div>
                    </button>

                    <div x-show="open" x-cloak x-transition
                        class="absolute right-0 top-full mt-2 w-52 clinic-card p-1.5 shadow-card-hover z-40">
                        <div class="px-3 py-2 border-b border-clinic-border mb-1 sm:hidden">
                            <p class="text-sm font-semibold text-clinic-heading">{{ auth()->user()->name }}</p>
                            <p class="text-xs text-clinic-muted capitalize">{{ auth()->user()->role }}</p>
                        </div>

                        <a href="{{ route('profile.edit') }}"
                            class="flex items-center gap-2 px-3 py-2 rounded-lg text-sm text-clinic-text hover:bg-slate-100 hover:text-clinic-heading">
                            <x-icon name="settings" class="w-4 h-4" />
                            Profile settings
                        </a>

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit"
                                class="w-full flex items-center gap-2 px-3 py-2 rounded-lg text-sm text-clinic-danger-text hover:bg-clinic-danger-soft">
                                <x-icon name="logout" class="w-4 h-4" />
                                Log out
                            </button>
                        </form>
                    </div>
                </div>
            </header>

            <main class="flex-1 p-4 sm:p-6 max-w-[1600px] w-full">
                {{-- Flash messages live here, so no page has to repeat them. --}}
                @if (session('success'))
                    <x-alert type="success">{{ session('success') }}</x-alert>
                @endif
                @if (session('error'))
                    <x-alert type="error">{{ session('error') }}</x-alert>
                @endif
                @if (session('warning'))
                    <x-alert type="warning">{{ session('warning') }}</x-alert>
                @endif

                {{ $slot }}
            </main>
        </div>
    </div>
</body>

</html>
