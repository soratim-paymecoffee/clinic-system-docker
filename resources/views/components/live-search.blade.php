@props([
    // Index route that also responds to X-Requested-With with just the results partial.
    'url',
    // DOM id for the results container.
    'target',
    'placeholder' => 'Search…',
    'param' => 'search',
])

{{-- Debounced fetch-and-swap search. Used by the patients, doctors and
     medicines indexes — all three previously hand-rolled this same block. --}}
<div x-data="{
    search: @js(request($param)),
    controller: null,
    timer: null,
    loading: false,
    queueSearch() {
        clearTimeout(this.timer);
        this.timer = setTimeout(() => this.doSearch(), 250);
    },
    async doSearch() {
        if (this.controller) this.controller.abort();
        this.controller = new AbortController();
        this.loading = true;

        const url = new URL(@js($url));
        if (this.search) url.searchParams.set(@js($param), this.search);

        try {
            const res = await fetch(url, {
                headers: { 'X-Requested-With': 'XMLHttpRequest' },
                signal: this.controller.signal,
            });
            if (!res.ok) throw new Error(res.statusText);
            document.getElementById(@js($target)).innerHTML = await res.text();
            window.history.replaceState({}, '', url);
        } catch (e) {
            if (e.name !== 'AbortError') console.error(e);
        } finally {
            this.loading = false;
        }
    },
}">
    <div class="flex items-center gap-3 mb-4">
        <x-search-input x-model="search" x-on:input="queueSearch()" :placeholder="$placeholder"
            wrapper-class="w-full max-w-sm" />

        <span x-show="loading" x-cloak class="text-xs text-clinic-muted whitespace-nowrap">Searching…</span>
    </div>

    <div id="{{ $target }}" x-bind:class="loading && 'opacity-60 transition-opacity'">
        {{ $slot }}
    </div>
</div>
