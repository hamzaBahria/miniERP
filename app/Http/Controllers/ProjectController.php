<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Employee;
use Illuminate\Http\Request;

class ProjectController extends Controller
{
    public function index()
    {
        $projects = Project::withCount('tasks')->with('employees')->get();
        return view('projects.index', compact('projects'));
    }

    public function create()
    {
        $employees = Employee::orderBy('name')->get();
        return view('projects.create', compact('employees'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'        => 'required|string|max:255',
            'description' => 'nullable|string',
            'start_date'  => 'nullable|date',
            'end_date'    => 'nullable|date|after_or_equal:start_date',
            'status'      => 'required|in:ACTIF,EN_PAUSE,TERMINE',
            'employees'   => 'nullable|array',
            'employees.*' => 'exists:employees,id',
        ]);

        $project = Project::create($data);

        if (!empty($data['employees'])) {
            $project->employees()->sync($data['employees']);
        }

        return redirect()->route('projects.index')
                         ->with('success', 'Projet créé avec succès.');
    }

    public function show(Project $project)
    {
        $project->load(['tasks.employee', 'employees']);
        return view('projects.show', compact('project'));
    }

    public function edit(Project $project)
    {
        $employees        = Employee::orderBy('name')->get();
        $assignedIds      = $project->employees->pluck('id')->toArray();
        return view('projects.edit', compact('project', 'employees', 'assignedIds'));
    }

    public function update(Request $request, Project $project)
    {
        $data = $request->validate([
            'name'        => 'required|string|max:255',
            'description' => 'nullable|string',
            'start_date'  => 'nullable|date',
            'end_date'    => 'nullable|date|after_or_equal:start_date',
            'status'      => 'required|in:ACTIF,EN_PAUSE,TERMINE',
            'employees'   => 'nullable|array',
            'employees.*' => 'exists:employees,id',
        ]);

        $project->update($data);
        $project->employees()->sync($data['employees'] ?? []);

        return redirect()->route('projects.index')
                         ->with('success', 'Projet mis à jour avec succès.');
    }

    public function destroy(Project $project)
    {
        $project->delete();
        return redirect()->route('projects.index')
                         ->with('success', 'Projet supprimé avec succès.');
    }
}
