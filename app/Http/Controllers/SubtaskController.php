<?php

namespace App\Http\Controllers;

use App\Models\Task;
use App\Models\Subtask;
use Illuminate\Http\Request;

class SubtaskController extends Controller
{
    public function store(Request $request, Task $task)
    {
        $request->validate([
            'title' => 'required|string|max:255',
        ]);

        $task->subtasks()->create([
            'title' => $request->title,
        ]);

        return back()->with('success', 'Subtugas berhasil ditambahkan!');
    }

    public function updateStatus(Request $request, Subtask $subtask)
    {
        $subtask->update([
            'is_completed' => $request->has('is_completed'),
        ]);

        return back()->with('success', 'Status subtugas diperbarui!');
    }

    public function destroy(Subtask $subtask)
    {
        $subtask->delete();
        return back()->with('success', 'Subtugas berhasil dihapus!');
    }
}
