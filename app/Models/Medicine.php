<?php

namespace App\Models;

use App\Traits\HasDualCurrency;
use App\Traits\LogsActivity;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Medicine extends Model
{
    use HasDualCurrency, HasFactory, LogsActivity;

    public function activityLabel(): string
    {
        return $this->name;
    }

    protected $fillable = ['medicine_category_id', 'name', 'price_usd', 'stock_qty', 'unit', 'low_stock_threshold', 'description'];

    protected $usdFields = ['price_usd'];

    public function medicineCategory()
    {
        return $this->belongsTo(MedicineCategory::class);
    }

    public function isLowStock(): bool
    {
        return $this->stock_qty <= $this->low_stock_threshold;
    }
}