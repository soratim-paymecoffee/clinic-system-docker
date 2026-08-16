@props(['action', 'label' => 'this item'])

<form action="{{ $action }}" method="POST" x-data="{ confirmOpen: false }" class="inline">
    @csrf
    @method('DELETE')

    <button type="button" @click="confirmOpen = true" class="text-red-500 hover:underline">
        Delete
    </button>

    <div
        x-show="confirmOpen"
        x-cloak
        x-on:keydown.escape.window="confirmOpen = false"
        class="fixed inset-0 z-50 flex items-center justify-center px-4"
    >
        <div class="absolute inset-0 bg-slate-900/40" @click="confirmOpen = false"></div>

        <div
            class="relative bg-white rounded-xl shadow-xl w-full max-w-sm p-6"
            @click.stop
            x-show="confirmOpen"
            x-transition:enter="ease-out duration-200"
            x-transition:enter-start="opacity-0 scale-95"
            x-transition:enter-end="opacity-100 scale-100"
        >
            <h3 class="font-heading font-semibold text-clinic-heading text-lg mb-2">Delete {{ $label }}?</h3>
            <p class="text-sm text-clinic-text mb-5">
                This can't be undone. If {{ $label }} is still linked to other records
                (like invoices or appointments), the deletion will be blocked and you'll see why.
            </p>
            <div class="flex justify-end gap-3">
                <button type="button" @click="confirmOpen = false"
                    class="px-4 py-2 text-sm font-medium text-clinic-text hover:bg-slate-100 rounded-lg">
                    Cancel
                </button>
                <button type="submit"
                    class="px-4 py-2 text-sm font-semibold text-white bg-red-500 hover:bg-red-600 rounded-lg">
                    Delete
                </button>
            </div>
        </div>
    </div>
</form>
