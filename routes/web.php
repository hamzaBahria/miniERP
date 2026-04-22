<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DepartmentController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\UserController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

/* ── Dashboard ──────────────────────────────────────────────── */
Route::get('/home', [HomeController::class, 'index'])->name('home')->middleware('auth');
Route::get('/', [HomeController::class, 'index'])->middleware('auth');

/* ── Départements ───────────────────────────────────────────── */
Route::middleware('auth')->group(function () {
    Route::get('/departments',              [DepartmentController::class, 'index'])->name('departments.index');
    Route::get('/departments/create',       [DepartmentController::class, 'create'])->name('departments.create');
    Route::post('/departments',             [DepartmentController::class, 'store'])->name('departments.store');
    Route::get('/departments/{id}/edit',    [DepartmentController::class, 'edit'])->name('departments.edit');
    Route::post('/departments/{id}',        [DepartmentController::class, 'update'])->name('departments.update');
    Route::delete('/departments/{id}',      [DepartmentController::class, 'destroy'])->name('departments.destroy');
});

/* ── Employés ───────────────────────────────────────────────── */
Route::resource('employees', EmployeeController::class)->middleware('auth');

/* ── Projets ────────────────────────────────────────────────── */
Route::resource('projects', ProjectController::class)->middleware('auth');

/* ── Tâches ─────────────────────────────────────────────────── */
Route::middleware('auth')->group(function () {
    Route::get('/tasks',                     [TaskController::class, 'index'])->name('tasks.index');
    Route::post('/tasks',                    [TaskController::class, 'store'])->name('tasks.store');
    Route::put('/tasks/{task}',              [TaskController::class, 'update'])->name('tasks.update');
    Route::delete('/tasks/{task}',           [TaskController::class, 'destroy'])->name('tasks.destroy');
    Route::patch('/tasks/{task}/status',     [TaskController::class, 'updateStatus'])->name('tasks.updateStatus');
});


/* ── Gestion utilisateurs (Admin seulement) ─────────────────── */
Route::middleware(['auth', 'admin'])->group(function () {
    Route::get('/users',          [UserController::class, 'index'])->name('users.index');
    Route::post('/users',         [UserController::class, 'store'])->name('users.store');
    Route::get('/users/{user}/edit',   [UserController::class, 'edit'])->name('users.edit');
    Route::put('/users/{user}',        [UserController::class, 'update'])->name('users.update');
    Route::delete('/users/{user}',     [UserController::class, 'destroy'])->name('users.destroy');
});

/* ── Auth ───────────────────────────────────────────────────── */
Auth::routes();
