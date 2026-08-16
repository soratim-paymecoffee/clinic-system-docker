<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Traits\LogsActivity;
use Illuminate\Database\Eloquent\Model;

class Appointment extends Model
{
    use HasFactory, LogsActivity;

    public function activityLabel(): string
    {
        return 'Appointment #' . $this->id . ' — ' . ($this->patient?->name ?? 'Unknown patient');
    }

    /** Single source of truth for the allowed statuses (validation, filters, UI). */
    public const STATUSES = ['pending', 'confirmed', 'done', 'cancelled'];

    protected $fillable = ['patient_id', 'doctor_id', 'appointment_at', 'status', 'note'];

    protected $casts = [
        'appointment_at' => 'datetime',
    ];

    public function patient()
    {
        return $this->belongsTo(Patient::class);
    }

    public function doctor()
    {
        return $this->belongsTo(Doctor::class);
    }
}
