<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    use HasFactory;

    // Tambahkan due_date, start_date dan assigned_to ke fillable
    protected $fillable = ['project_id', 'title', 'status', 'due_date', 'start_date', 'assigned_to'];

    // Beritahu Laravel bahwa field berikut adalah sebuah tanggal (date)
    protected $casts = [
        'due_date' => 'date',
        'start_date' => 'date',
    ];

    public function project()
    {
        return $this->belongsTo(Project::class);
    }

    public function assignedUser()
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }
    // Relasi: 1 Tugas bisa memiliki banyak komentar
    public function comments()
    {
        return $this->hasMany(Comment::class);
    }

    // Relasi: 1 Tugas bisa memiliki banyak lampiran
    public function attachments()
    {
        return $this->hasMany(Attachment::class);
    }

    public function subtasks()
    {
        return $this->hasMany(Subtask::class);
    }

    public function timeLogs()
    {
        return $this->hasMany(TimeLog::class);
    }

    public function getTotalDurationAttribute()
    {
        return $this->timeLogs()->sum('duration');
    }

    public function getActiveTimeLogAttribute()
    {
        return $this->timeLogs()->whereNull('end_time')->where('user_id', auth()->id())->first();
    }
}
