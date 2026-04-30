<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\Project;
use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TaskController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $tasksQuery = Task::with(['project', 'employee']);

        if ($user->isEmploye()) {
            $tasksQuery->where('employee_id', $user->employee?->id ?? 0);
        }

        $tasks = $tasksQuery->get();
        $projects = $user->isAdmin() ? Project::orderBy('name')->get() : collect();
        $employees = $user->isAdmin() ? Employee::orderBy('name')->get() : collect();

        return view('tasks.index', compact('tasks', 'projects', 'employees'));
    }

    public function store(Request $request)
    {
        $this->ensureAdmin();

        $data = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'status' => 'required|in:TODO,IN_PROGRESS,DONE',
            'project_id' => 'required|exists:projects,id',
            'employee_id' => 'required|exists:employees,id',
        ]);

        Task::create($data);

        return redirect()->route('tasks.index')
            ->with('success', 'Tache creee avec succes.');
    }

    public function update(Request $request, Task $task)
    {
        $this->ensureAdmin();

        $data = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'status' => 'required|in:TODO,IN_PROGRESS,DONE',
            'project_id' => 'required|exists:projects,id',
            'employee_id' => 'required|exists:employees,id',
        ]);

        $task->update($data);

        return redirect()->route('tasks.index')
            ->with('success', 'Tache mise a jour avec succes.');
    }

    public function updateStatus(Request $request, Task $task)
    {
        $request->validate([
            'status' => 'required|in:TODO,IN_PROGRESS,DONE',
        ]);

        $this->authorizeTaskAccess($task);

        $task->update(['status' => $request->status]);

        return redirect()->route('tasks.index');
    }

    public function destroy(Task $task)
    {
        $this->ensureAdmin();

        $task->delete();

        return redirect()->route('tasks.index')
            ->with('success', 'Tache supprimee avec succes.');
    }

    protected function ensureAdmin(): void
    {
        abort_unless(Auth::user()?->isAdmin(), 403);
    }

    protected function authorizeTaskAccess(Task $task): void
    {
        $user = Auth::user();

        if ($user?->isAdmin()) {
            return;
        }

        abort_unless(
            $user?->isEmploye() && $user->employee && $task->employee_id === $user->employee->id,
            403
        );
    }
}
