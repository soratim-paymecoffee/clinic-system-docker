<?php

namespace App\Models;

use App\Traits\HasDualCurrency;
use App\Traits\LogsActivity;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Room extends Model
{
    use HasDualCurrency, HasFactory, LogsActivity;

    public function activityLabel(): string
    {
        return 'Room ' . $this->room_number;
    }

    protected $fillable = ['room_type_id', 'room_number', 'price_per_day_usd', 'status', 'current_patient_id'];

    protected $usdFields = ['price_per_day_usd'];

    public function roomType()
    {
        return $this->belongsTo(RoomType::class);
    }

    public function currentPatient()
    {
        return $this->belongsTo(Patient::class, 'current_patient_id');
    }
}