<?php

namespace App\Models;

use App\Traits\HasDualCurrency;
use App\Traits\LogsActivity;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MedicineInvoice extends Model
{
    use HasDualCurrency, HasFactory, LogsActivity;

    public function activityLabel(): string
    {
        return 'Pharmacy Invoice #' . $this->id . ' — ' . ($this->patient?->name ?? 'Unknown patient');
    }

    protected $fillable = ['patient_id', 'invoice_date', 'total_usd', 'status'];

    protected $usdFields = ['total_usd'];

    protected $casts = [
        'invoice_date' => 'date',
    ];

    public function patient()
    {
        return $this->belongsTo(Patient::class);
    }

    public function details()
    {
        return $this->hasMany(MedicineInvoiceDetail::class);
    }
}