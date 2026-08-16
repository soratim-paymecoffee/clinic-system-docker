<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Traits\LogsActivity;
use Illuminate\Database\Eloquent\Model;

class IllCategory extends Model
{
    use HasFactory, LogsActivity;

    public function activityLabel(): string
    {
        return $this->name;
    }

    protected $fillable = ['name', 'description'];

    public function illTypes()
    {
        return $this->hasMany(IllType::class);
    }
}