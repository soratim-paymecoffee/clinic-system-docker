<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Traits\LogsActivity;
use Illuminate\Database\Eloquent\Model;

class Patient extends Model
{
    use HasFactory, LogsActivity;

    public function activityLabel(): string
    {
        return $this->name;
    }

    protected $fillable = ['name', 'gender', 'age', 'phone', 'address', 'registered_date'];

    protected $casts = [
        'registered_date' => 'datetime',
    ];

    public function appointments()
    {
        return $this->hasMany(Appointment::class);
    }

    public function illInvoices()
    {
        return $this->hasMany(IllInvoice::class);
    }

    public function medicineInvoices()
    {
        return $this->hasMany(MedicineInvoice::class);
    }

    public function roomInvoices()
    {
        return $this->hasMany(RoomInvoice::class);
    }
}