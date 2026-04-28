<?php

namespace App\Http\Controllers;

use App\Models\Task;
use App\Models\TimeLog;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class TimeLogController extends Controller
{
    public function start(Task $task)
    {
        $userId = Auth::id();

        // Cek apakah ada timer yang masih jalan untuk user ini
        $activeLog = TimeLog::where('user_id', $userId)
            ->whereNull('end_time')
            ->first();

        if ($activeLog) {
            return back()->with('error', 'Anda masih memiliki timer yang berjalan di tugas lain. Berhentikan dulu sebelum mulai baru.');
        }

        TimeLog::create([
            'task_id' => $task->id,
            'user_id' => $userId,
            'start_time' => now(),
        ]);

        return back()->with('success', 'Timer dimulai!');
    }

    public function stop(TimeLog $timeLog)
    {
        if ($timeLog->user_id !== Auth::id()) {
            return back()->with('error', 'Bukan timer Anda.');
        }

        $endTime = now();
        $duration = $endTime->diffInSeconds($timeLog->start_time);

        $timeLog->update([
            'end_time' => $endTime,
            'duration' => $duration,
        ]);

        return back()->with('success', 'Timer dihentikan! Durasi tercatat.');
    }
}
