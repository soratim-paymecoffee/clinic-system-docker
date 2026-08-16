<?php

namespace App\Models;

use App\Traits\HasDualCurrency;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MedicineInvoiceDetail extends Model
{
    use HasDualCurrency, HasFactory;

    protected $fillable = ['medicine_invoice_id', 'medicine_id', 'qty', 'price_usd', 'amount_usd'];

    protected $usdFields = ['price_usd', 'amount_usd'];

    public function medicineInvoice()
    {
        return $this->belongsTo(MedicineInvoice::class);
    }

    public function medicine()
    {
        return $this->belongsTo(Medicine::class);
    }
}