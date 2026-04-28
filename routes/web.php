<?php

use App\Http\Controllers\ProjectController;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;

// RUTE HALAMAN UTAMA (Mencegah 404 Not Found)
Route::get('/', function () {
    return redirect()->route('projects.index');
});

// 1. RUTE PUBLIK (Pengunjung hanya bisa melihat / Read-Only)
Route::get('/projects', [ProjectController::class, 'index'])->name('projects.index');
Route::get('/projects/{project}', [ProjectController::class, 'show'])->name('projects.show');
Route::get('/tasks/{task}', [TaskController::class, 'show'])->name('tasks.show');

// 2. RUTE TERLINDUNGI (Wajib Login)
Route::middleware(['auth'])->group(function () {
    // Dashboard hanya untuk yang login
    // Pastikan Anda memanggil DashboardController di bagian atas file:
    // use App\Http\Controllers\DashboardController;

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Mengelola Proyek (Create, Store, dll)
    Route::get('/projects/create', [ProjectController::class, 'create'])->name('projects.create');
    Route::post('/projects', [ProjectController::class, 'store'])->name('projects.store');
    
    // Mengelola Tugas
    Route::post('/projects/{project}/tasks', [TaskController::class, 'store'])->name('tasks.store');
    Route::patch('/tasks/{task}/status', [TaskController::class, 'updateStatus'])->name('tasks.updateStatus');

    Route::post('/tasks/{task}/comments', [\App\Http\Controllers\CommentController::class, 'store'])->name('comments.store');
    
    // Mengelola Lampiran
    Route::post('/tasks/{task}/attachments', [\App\Http\Controllers\AttachmentController::class, 'store'])->name('attachments.store');
    Route::delete('/attachments/{attachment}', [\App\Http\Controllers\AttachmentController::class, 'destroy'])->name('attachments.destroy');

    // Mengelola Subtugas (Checklist)
    Route::post('/tasks/{task}/subtasks', [\App\Http\Controllers\SubtaskController::class, 'store'])->name('subtasks.store');
    Route::patch('/subtasks/{subtask}/status', [\App\Http\Controllers\SubtaskController::class, 'updateStatus'])->name('subtasks.updateStatus');
    Route::delete('/subtasks/{subtask}', [\App\Http\Controllers\SubtaskController::class, 'destroy'])->name('subtasks.destroy');

    // Mengelola Time Logs (Timer)
    Route::post('/tasks/{task}/time-logs/start', [\App\Http\Controllers\TimeLogController::class, 'start'])->name('time-logs.start');
    Route::patch('/time-logs/{timeLog}/stop', [\App\Http\Controllers\TimeLogController::class, 'stop'])->name('time-logs.stop');

    // Mengelola Risiko (Risk Management)
    Route::get('/projects/{project}/risks', [\App\Http\Controllers\RiskController::class, 'index'])->name('risks.index');
    Route::post('/projects/{project}/risks', [\App\Http\Controllers\RiskController::class, 'store'])->name('risks.store');
    Route::patch('/risks/{risk}/status', [\App\Http\Controllers\RiskController::class, 'updateStatus'])->name('risks.updateStatus');
    Route::delete('/risks/{risk}', [\App\Http\Controllers\RiskController::class, 'destroy'])->name('risks.destroy');

    // Workspace Pribadi (Tugas Saya)
    Route::get('/my-tasks', [\App\Http\Controllers\MyTaskController::class, 'index'])->name('my-tasks.index');

    // Laporan Harian (Daily Stand-up)
    Route::get('/standups', [\App\Http\Controllers\StandupController::class, 'index'])->name('standups.index');
    Route::post('/standups', [\App\Http\Controllers\StandupController::class, 'store'])->name('standups.store');

    // Gantt Chart & Timeline
    Route::get('/projects/{project}/gantt', [\App\Http\Controllers\GanttController::class, 'index'])->name('gantt.index');

    // Mengelola Karyawan (Hanya Admin)
    Route::get('/employees', [\App\Http\Controllers\EmployeeController::class, 'index'])->name('employees.index');
    Route::post('/employees', [\App\Http\Controllers\EmployeeController::class, 'store'])->name('employees.store');
    Route::get('/admin/workload', [\App\Http\Controllers\WorkloadController::class, 'index'])->name('admin.workload');
});

require __DIR__.'/auth.php';