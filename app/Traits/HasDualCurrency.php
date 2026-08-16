<?php

namespace App\Traits;

use App\Models\Setting;

trait HasDualCurrency
{
    /**
     * Get the Riel-converted value for a given USD field.
     * Usage in Blade: $room->rielValue('price_per_day_usd')
     *
     * Reads the live rate from Settings (editable by admins) rather than the
     * static .env value, so a rate change applies immediately, everywhere.
     */
    public function rielValue(string $usdField): float
    {
        $rate = Setting::get('exchange_rate_riel', config('clinic.exchange_rate_riel'));
        return round(($this->{$usdField} ?? 0) * $rate);
    }

    /**
     * Format a USD field as a dual-currency display string.
     * Usage in Blade: $room->formatDual('price_per_day_usd')
     */
    public function formatDual(string $usdField): string
    {
        $usd = number_format($this->{$usdField} ?? 0, 2);
        $riel = number_format($this->rielValue($usdField));
        return "៛ {$riel} / \${$usd}";
    }
}
