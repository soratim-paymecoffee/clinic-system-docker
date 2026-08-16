<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Traits\LogsActivity;
use Illuminate\Database\Eloquent\Model;

class Doctor extends Model
{
    use HasFactory, LogsActivity;

    public function activityLabel(): string
    {
        return 'Dr. ' . $this->name;
    }

    protected $fillable = ['department_id', 'user_id', 'name', 'sex', 'skill', 'phone', 'address'];

    public function department()
    {
        return $this->belongsTo(Department::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function appointments()
    {
        return $this->hasMany(Appointment::class);
    }
}