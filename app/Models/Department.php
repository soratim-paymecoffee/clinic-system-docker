<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Traits\LogsActivity;
use Illuminate\Database\Eloquent\Model;

class Department extends Model
{
    use HasFactory, LogsActivity;

    public function activityLabel(): string
    {
        return $this->name;
    }

    protected $fillable = ['name', 'description'];

    public function doctors()
    {
        return $this->hasMany(Doctor::class);
    }
}
