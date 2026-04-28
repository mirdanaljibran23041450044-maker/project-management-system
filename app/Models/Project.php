<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'description', 'status'];

    // Relasi: 1 Project memiliki banyak Task
    public function tasks()
    {
        return $this->hasMany(Task::class);
    }

    public function risks()
    {
        return $this->hasMany(Risk::class);
    }
}
