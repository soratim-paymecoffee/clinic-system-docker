{{-- Confirm-before-logout, so a stray click at a busy reception desk doesn't sign staff out. --}}
<div x-data="{ confirming: false }">
    <button type="button" @click="confirming = true"
        class="w-full flex items-center justify-center gap-2 px-3 py-2.5 rounded-xl text-sm font-semibold
               bg-clinic-danger-soft text-clinic-danger-text border border-clinic-danger/20
               hover:bg-clinic-danger hover:text-white hover:border-clinic-danger transition-colors">
        <x-icon name="logout" class="w-4 h-4" />
        <span>Log out</span>
    </button>

    {{--
        Teleported to <body> so this overlay is a direct child of the root stacking
        context. Previously it was nested inside the sidebar, and the sticky/backdrop-blur
        header (its own stacking context) could still paint above the dark overlay in that
        strip — showing the exchange-rate pill "glowing" over an otherwise dimmed page.
    --}}
    <template x-teleport="body">
        <div x-show="confirming" x-cloak class="fixed inset-0 z-[100] flex items-center justify-center px-6"
            @keydown.escape.window="confirming = false" role="dialog" aria-modal="true">

            <div x-show="confirming" x-transition.opacity @click="confirming = false"
                class="absolute inset-0 bg-slate-900/50"></div>

            <div x-show="confirming" x-transition class="relative clinic-card shadow-card-hover w-full max-w-sm p-6">
                <h2 class="text-lg font-heading font-semibold text-clinic-heading text-center mb-2">Log out?</h2>
                <p class="text-sm text-clinic-text text-center mb-6">
                    You'll need to log in again to access the clinic dashboard.
                </p>

                <div class="flex flex-col gap-2">
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="btn btn-danger w-full">Yes, log out</button>
                    </form>
                    <button type="button" @click="confirming = false" class="btn btn-secondary w-full">Cancel</button>
                </div>
            </div>
        </div>
    </template>
</div>
