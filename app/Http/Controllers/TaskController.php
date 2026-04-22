<?php

namespace App\Http\Controllers;

use App\Models\Task;
use App\Models\Project;
use App\Models\Employee;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    public function index()
    {
        $tasks = Task::with(['project', 'employee'])->get();
        $projects = Project::orderBy('name')->get();
        $employees = Employee::orderBy('name')->get();
        return view('tasks.index', compact('tasks', 'projects', 'employees'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'status' => 'required|in:TODO,IN_PROGRESS,DONE',
            'project_id' => 'required|exists:projects,id',
            'employee_id' => 'required|exists:employees,id',
        ]);

        Task::create($data);

        return redirect()->route('tasks.index')
            ->with('success', 'Tâche créée avec succès.');
    }

    public function update(Request $request, Task $task)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'status' => 'required|in:TODO,IN_PROGRESS,DONE',
            'project_id' => 'required|exists:projects,id',
            'employee_id' => 'required|exists:employees,id',
        ]);

        $task->update($data);

        return redirect()->route('tasks.index')
            ->with('success', 'Tâche mise à jour avec succès.');
    }

    public function updateStatus(Request $request, Task $task)
    {
        $request->validate([
            'status' => 'required|in:TODO,IN_PROGRESS,DONE',
        ]);

        $task->update(['status' => $request->status]);

        return redirect()->route('tasks.index');
    }

    public function destroy(Task $task)
    {
        $task->delete();
        return redirect()->route('tasks.index')
            ->with('success', 'Tâche supprimée avec succès.');
    }
}
