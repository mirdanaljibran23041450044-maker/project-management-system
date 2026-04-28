<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Auth;
use Illuminate\Routing\Controller;

class TaskController extends Controller
{
    public function show(Task $task)
    {
        // Eager load comments and attachments with the associated user
        $task->load(['comments.user', 'attachments.user']);
        
        return view('tasks.show', compact('task'));
    }

    // Menyimpan tugas baru ke dalam proyek
    public function store(Request $request, Project $project)
    {
        Gate::authorize('manage-projects');

        $request->validate([
            'title' => 'required|string|max:255',
            'start_date' => 'nullable|date',
            'due_date' => 'nullable|date',
            'assigned_to' => 'nullable|exists:users,id',
        ]);

        $project->tasks()->create([
            'title' => $request->title,
            'status' => 'todo',
            'start_date' => $request->start_date,
            'due_date' => $request->due_date,
            'assigned_to' => $request->assigned_to,
        ]);

        return back()->with('success', 'Tugas berhasil ditambahkan!');
    }

    // Memperbarui status tugas (Pindah kolom Kanban: Todo -> In Progress -> Done)
    public function updateStatus(Request $request, Task $task)
    {
        $request->validate([
            'status' => 'required|in:todo,in_progress,in_review,done',
        ]);

        // ATURAN IZIN (Security Logic):
        if (Auth::user()->role === 'admin') {
            // Admin bebas memindahkan ke mana saja
            $task->update(['status' => $request->status]);
        } else {
            // Staf hanya bisa memindahkan tugasnya sendiri ke 'in_review' dari 'in_progress'
            if ($task->assigned_to === Auth::id() && $request->status === 'in_review') {
                $task->update(['status' => 'in_review']);
            } else {
                return back()->with('error', 'Hanya Admin yang bisa mengubah status ini atau memindahkan ke Selesai.');
            }
        }

        return back()->with('success', 'Status tugas diperbarui!');
    }
}