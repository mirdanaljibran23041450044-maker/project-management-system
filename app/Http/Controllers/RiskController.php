<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Risk;
use Illuminate\Http\Request;

class RiskController extends Controller
{
    public function index(Project $project)
    {
        $risks = $project->risks()->orderBy('rpn_score', 'desc')->get();
        return view('risks.index', compact('project', 'risks'));
    }

    public function store(Request $request, Project $project)
    {
        $validated = $request->validate([
            'description' => 'required|string|max:255',
            'severity' => 'required|integer|min:1|max:10',
            'occurrence' => 'required|integer|min:1|max:10',
            'detection' => 'required|integer|min:1|max:10',
            'mitigation_plan' => 'nullable|string',
        ]);

        $validated['project_id'] = $project->id;
        $validated['rpn_score'] = $validated['severity'] * $validated['occurrence'] * $validated['detection'];
        
        Risk::create($validated);

        return back()->with('success', 'Risiko berhasil ditambahkan!');
    }

    public function updateStatus(Request $request, Risk $risk)
    {
        $risk->update(['status' => $request->status]);
        return back()->with('success', 'Status risiko diperbarui!');
    }

    public function destroy(Risk $risk)
    {
        $risk->delete();
        return back()->with('success', 'Risiko dihapus!');
    }
}
