<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class ProjectController extends Controller
{
    // Menampilkan daftar proyek
    public function index()
    {
        $projects = Project::latest()->get();
        return view('projects.index', compact('projects'));
    }

    // Menampilkan form tambah proyek
    public function create()
    {
        Gate::authorize('manage-projects');
        return view('projects.create');
    }

    // Menyimpan data proyek baru ke database
    public function store(Request $request)
    {
        Gate::authorize('manage-projects');
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'status' => 'required|in:pending,active,completed',
        ]);

        Project::create($request->all());

        return redirect()->route('projects.index')->with('success', 'Proyek berhasil ditambahkan!');
    }
    // Tambahkan ini di dalam class ProjectController

    public function show(Project $project)
    {
        // Mengambil semua task yang terkait dengan proyek ini
        $tasks = $project->tasks()->with(['comments.user', 'assignedUser'])->get();
        
        // Memisahkan task berdasarkan status untuk papan Kanban
        $todo = $tasks->where('status', 'todo');
        $inProgress = $tasks->where('status', 'in_progress');
        $inReview = $tasks->where('status', 'in_review');
        $done = $tasks->where('status', 'done');

        // Ambil daftar karyawan untuk dropdown penugasan
        $users = \App\Models\User::where('role', 'user')->get();

        return view('projects.show', compact('project', 'todo', 'inProgress', 'inReview', 'done', 'users'));
    }
}
