<?php

namespace App\Models;

use App\Traits\HasDualCurrency;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class IllInvoiceDetail extends Model
{
    use HasDualCurrency, HasFactory;

    protected $fillable = ['ill_invoice_id', 'ill_type_id', 'price_usd'];

    protected $usdFields = ['price_usd'];

    public function illInvoice()
    {
        return $this->belongsTo(IllInvoice::class);
    }

    public function illType()
    {
        return $this->belongsTo(IllType::class);
    }
}