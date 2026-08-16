<x-layouts.dashboard title="Settings">
    <div class="mb-6">
        <h2 class="text-2xl font-heading font-bold text-clinic-heading">Settings</h2>
        <p class="text-sm text-clinic-text mt-1">System-wide values used across the clinic application.</p>
    </div>

    <div class="max-w-lg">
        <form action="{{ route('settings.update') }}" method="POST" class="clinic-card p-6 space-y-4">
            @csrf
            @method('PUT')

            <div>
                <h3 class="font-heading font-semibold text-clinic-heading flex items-center gap-2 mb-1">
                    <x-icon name="dollar" class="w-4 h-4 text-clinic-accent" />
                    Currency Exchange Rate
                </h3>
                <p class="text-sm text-clinic-text mb-4">
                    Used everywhere USD amounts are shown alongside Riel — invoices, room and medicine pricing, and
                    the dashboard. Update this whenever the market rate changes instead of editing server files.
                </p>

                <label for="exchange_rate_riel" class="block text-sm font-medium text-clinic-heading mb-1">
                    ៛ per $1 USD
                </label>
                <div class="flex items-center gap-2">
                    <span class="text-clinic-text">$1 =</span>
                    <input id="exchange_rate_riel" type="number" step="1" min="1" name="exchange_rate_riel"
                        value="{{ old('exchange_rate_riel', $exchangeRateRiel) }}"
                        class="w-40 rounded-lg border-clinic-border focus:border-clinic-accent focus:ring-clinic-accent">
                    <span class="text-clinic-text">៛</span>
                </div>
                @error('exchange_rate_riel')
                    <p class="text-clinic-danger text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="pt-2 border-t border-clinic-border">
                <button type="submit"
                    class="bg-clinic-accent hover:bg-clinic-accent-hover text-white font-semibold px-5 py-2 rounded-lg">
                    Save Settings
                </button>
            </div>
        </form>
    </div>
</x-layouts.dashboard>
