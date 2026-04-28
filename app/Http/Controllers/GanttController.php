<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Task;
use Illuminate\Http\Request;
use Carbon\Carbon;

class GanttController extends Controller
{
    public function index(Project $project)
    {
        // Ambil semua tugas yang punya tanggal mulai dan tenggat
        $tasks = $project->tasks()
            ->whereNotNull('start_date')
            ->whereNotNull('due_date')
            ->orderBy('start_date')
            ->get();

        if ($tasks->isEmpty()) {
            return view('gantt.index', compact('project', 'tasks'));
        }

        // Tentukan rentang waktu untuk header Gantt
        $minDate = Carbon::parse($tasks->min('start_date'))->startOfMonth();
        $maxDate = Carbon::parse($tasks->max('due_date'))->endOfMonth();
        
        $totalDays = $minDate->diffInDays($maxDate) + 1;
        
        // Generate list hari untuk header
        $days = [];
        $current = $minDate->copy();
        while ($current <= $maxDate) {
            $days[] = [
                'date' => $current->copy(),
                'is_weekend' => $current->isWeekend(),
                'day_name' => $current->format('D'),
                'day_number' => $current->format('d'),
            ];
            $current->addDay();
        }

        return view('gantt.index', compact('project', 'tasks', 'days', 'minDate', 'maxDate', 'totalDays'));
    }
}
