<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Task;
use Illuminate\Http\Request;

class WorkloadController extends Controller
{
    public function index()
    {
        // Ambil semua karyawan beserta relasi tugas dan log waktu
        $employees = User::with(['department', 'timeLogs'])
            ->where('role', 'user')
            ->get()
            ->map(function ($user) {
                // Hitung tugas yang sedang dikerjakan (in_progress) yang ditugaskan ke user ini
                $activeTasksCount = Task::where('assigned_to', $user->id)
                    ->where('status', 'in_progress')
                    ->count();
                
                // Hitung total durasi minggu ini (dalam detik)
                $totalDurationSeconds = $user->timeLogs()
                    ->where('start_time', '>=', now()->startOfWeek())
                    ->sum('duration');
                
                $user->active_tasks_count = $activeTasksCount;
                $user->total_hours = round($totalDurationSeconds / 3600, 1);
                
                return $user;
            });

        return view('admin.workload', compact('employees'));
    }
}
