<?php

namespace App\Models;

use App\Traits\HasDualCurrency;
use App\Traits\LogsActivity;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class IllType extends Model
{
    use HasDualCurrency, HasFactory, LogsActivity;

    public function activityLabel(): string
    {
        return $this->name;
    }

    protected $fillable = ['ill_category_id', 'name', 'price_usd', 'description'];

    protected $usdFields = ['price_usd'];

    public function illCategory()
    {
        return $this->belongsTo(IllCategory::class);
    }
}