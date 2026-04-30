<?php

namespace App\Http\Controllers;

use App\Models\Task;
use App\Models\Project;
use App\Models\Employee;
use App\Models\Department;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Tableau de bord : statistiques globales.
     */
    public function index()
    {
        if (auth()->user()->isEmploye()) {
            return redirect()->route('tasks.index');
        }

        $totalEmployees   = Employee::count();
        $totalDepartments = Department::count();
        $totalProjects    = Project::count();
        $totalTasksDone   = Task::where('status', 'DONE')->count();
        $totalTasks       = Task::count();

        $recentProjects = Project::withCount('tasks')
                                 ->latest()
                                 ->take(5)
                                 ->get();

        $tasksByStatus = [
            'TODO'        => Task::where('status', 'TODO')->count(),
            'IN_PROGRESS' => Task::where('status', 'IN_PROGRESS')->count(),
            'DONE'        => Task::where('status', 'DONE')->count(),
        ];

        return view('home', compact(
            'totalEmployees',
            'totalDepartments',
            'totalProjects',
            'totalTasksDone',
            'totalTasks',
            'recentProjects',
            'tasksByStatus'
        ));
    }
}
