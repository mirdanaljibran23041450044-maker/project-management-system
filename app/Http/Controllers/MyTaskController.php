<?php

namespace App\Http\Controllers;

use App\Models\Task;
use App\Models\TimeLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MyTaskController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        
        // Ambil semua tugas yang ditugaskan ke user ini
        $tasks = Task::where('assigned_to', $user->id)
            ->with('project')
            ->get();
            
        $todoTasks = $tasks->where('status', 'todo');
        $inProgressTasks = $tasks->where('status', 'in_progress');
        $inReviewTasks = $tasks->where('status', 'in_review');
        $completedTasks = $tasks->where('status', 'done');
        
        // Hitung total jam kerja minggu ini
        $weeklySeconds = TimeLog::where('user_id', $user->id)
            ->where('start_time', '>=', now()->startOfWeek())
            ->sum('duration');
        $weeklyHours = round($weeklySeconds / 3600, 1);
        
        // Deadline mendesak (3 hari ke depan)
        $upcomingDeadlines = $tasks->where('status', '!=', 'done')
            ->whereNotNull('due_date')
            ->where('due_date', '<=', now()->addDays(3))
            ->where('due_date', '>=', now()->startOfDay());

        return view('my-tasks.index', compact(
            'tasks',
            'todoTasks', 
            'inProgressTasks', 
            'inReviewTasks',
            'completedTasks', 
            'weeklyHours', 
            'upcomingDeadlines'
        ));
    }
}
