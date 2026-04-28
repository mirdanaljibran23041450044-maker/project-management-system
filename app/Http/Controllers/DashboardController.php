<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Task;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        // Menghitung statistik untuk ditampilkan di Dashboard
        $totalProjects = Project::count();
        $activeProjects = Project::where('status', 'active')->count();
        
        $totalTasks = Task::count();
        $completedTasks = Task::where('status', 'done')->count();

        // Statistik Tingkat Lanjut
        $totalEmployees = \App\Models\User::where('role', 'user')->count();
        $departmentCount = \App\Models\Department::count();
        $criticalRisks = \App\Models\Risk::where('rpn_score', '>=', 100)->where('status', 'open')->count();
        
        // Karyawan yang sedang menjalankan timer
        $activeTimers = \App\Models\TimeLog::whereNull('end_time')->count();

        return view('dashboard', compact(
            'totalProjects', 
            'activeProjects', 
            'totalTasks', 
            'completedTasks',
            'totalEmployees',
            'departmentCount',
            'criticalRisks',
            'activeTimers'
        ));
    }
}