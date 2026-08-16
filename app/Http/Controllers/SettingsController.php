<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use Illuminate\Http\Request;

class SettingsController extends Controller
{
    /**
     * Show system settings. Admin-only (see routes/web.php).
     *
     * Currently exposes the USD → Riel exchange rate used everywhere dual
     * currency is displayed (invoices, dashboard, room/medicine pricing).
     * More settings can be added here later without a new page.
     */
    public function edit()
    {
        $exchangeRateRiel = Setting::get('exchange_rate_riel', config('clinic.exchange_rate_riel'));

        return view('settings.edit', compact('exchangeRateRiel'));
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'exchange_rate_riel' => 'required|numeric|min:1|max:1000000',
        ]);

        Setting::set('exchange_rate_riel', $validated['exchange_rate_riel']);

        return back()->with('success', 'Settings updated. The new exchange rate applies immediately across the system.');
    }
}
