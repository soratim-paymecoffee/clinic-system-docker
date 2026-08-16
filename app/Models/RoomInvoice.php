<?php

namespace App\Models;

use App\Traits\HasDualCurrency;
use App\Traits\LogsActivity;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RoomInvoice extends Model
{
    use HasDualCurrency, HasFactory, LogsActivity;

    public function activityLabel(): string
    {
        return 'Room Invoice #' . $this->id . ' — ' . ($this->patient?->name ?? 'Unknown patient');
    }

    protected $fillable = ['patient_id', 'room_id', 'start_date', 'end_date', 'num_days', 'total_usd', 'status'];

    protected $usdFields = ['total_usd'];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
    ];

    public function patient()
    {
        return $this->belongsTo(Patient::class);
    }

    public function room()
    {
        return $this->belongsTo(Room::class);
    }
}
