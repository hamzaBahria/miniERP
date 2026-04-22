@extends('layouts.app')

@section('title', 'Tableau de bord')

@section('content')
<div class="container-fluid">
    <div class="page-title-head d-flex align-items-center mb-3">
        <div class="flex-grow-1">
            <h4 class="page-main-title m-0">Tableau de bord</h4>
        </div>
        <div class="text-muted fs-sm">
            <i class="ti ti-calendar me-1"></i>
            {{ now()->format('d/m/Y') }}
        </div>
    </div>

    {{-- ── KPI Cards ─────────────────────────────────────────── --}}
    <div class="row g-3 mb-4">
        <div class="col-6 col-xl-3">
            <div class="card border-0 h-100" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                <div class="card-body text-white">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <div class="avatar-md rounded-circle bg-white bg-opacity-25 d-flex align-items-center justify-content-center">
                            <i class="ti ti-users fs-24"></i>
                        </div>
                        <span class="badge bg-white bg-opacity-25 text-white fs-xs">Actif</span>
                    </div>
                    <h2 class="fw-bold mb-0">{{ $totalEmployees }}</h2>
                    <p class="mb-0 opacity-75 fs-sm">Employés</p>
                </div>
            </div>
        </div>

        <div class="col-6 col-xl-3">
            <div class="card border-0 h-100" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);">
                <div class="card-body text-white">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <div class="avatar-md rounded-circle bg-white bg-opacity-25 d-flex align-items-center justify-content-center">
                            <i class="ti ti-building fs-24"></i>
                        </div>
                        <span class="badge bg-white bg-opacity-25 text-white fs-xs">Total</span>
                    </div>
                    <h2 class="fw-bold mb-0">{{ $totalDepartments }}</h2>
                    <p class="mb-0 opacity-75 fs-sm">Départements</p>
                </div>
            </div>
        </div>

        <div class="col-6 col-xl-3">
            <div class="card border-0 h-100" style="background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);">
                <div class="card-body text-white">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <div class="avatar-md rounded-circle bg-white bg-opacity-25 d-flex align-items-center justify-content-center">
                            <i class="ti ti-layout-kanban fs-24"></i>
                        </div>
                        <span class="badge bg-white bg-opacity-25 text-white fs-xs">En cours</span>
                    </div>
                    <h2 class="fw-bold mb-0">{{ $totalProjects }}</h2>
                    <p class="mb-0 opacity-75 fs-sm">Projets</p>
                </div>
            </div>
        </div>

        <div class="col-6 col-xl-3">
            <div class="card border-0 h-100" style="background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%);">
                <div class="card-body text-white">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <div class="avatar-md rounded-circle bg-white bg-opacity-25 d-flex align-items-center justify-content-center">
                            <i class="ti ti-circle-check fs-24"></i>
                        </div>
                        <span class="badge bg-white bg-opacity-25 text-white fs-xs">Terminées</span>
                    </div>
                    <h2 class="fw-bold mb-0">{{ $totalTasksDone }}</h2>
                    <p class="mb-0 opacity-75 fs-sm">Tâches terminées</p>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-3">
        {{-- ── Task Status Chart ──────────────────────────────── --}}
        <div class="col-12 col-xl-4">
            <div class="card h-100">
                <div class="card-header border-light">
                    <h5 class="card-title mb-0 fw-semibold">
                        <i class="ti ti-chart-donut me-2 text-primary"></i>Statuts des tâches
                    </h5>
                </div>
                <div class="card-body">
                    @php
                        $total = $tasksByStatus['TODO'] + $tasksByStatus['IN_PROGRESS'] + $tasksByStatus['DONE'];
                        $todoW      = $total > 0 ? round($tasksByStatus['TODO']        / $total * 100) : 0;
                        $progressW  = $total > 0 ? round($tasksByStatus['IN_PROGRESS'] / $total * 100) : 0;
                        $doneW      = $total > 0 ? round($tasksByStatus['DONE']        / $total * 100) : 0;
                    @endphp

                    @if($total === 0)
                        <div class="text-center text-muted py-4">
                            <i class="ti ti-inbox fs-48 d-block mb-2"></i>
                            Aucune tâche pour le moment
                        </div>
                    @else
                        <div class="mb-4">
                            <div class="d-flex justify-content-between mb-1">
                                <span class="fs-sm fw-medium"><i class="ti ti-list me-1"></i>À faire</span>
                                <span class="fw-bold">{{ $tasksByStatus['TODO'] }}</span>
                            </div>
                            <div class="progress" style="height:8px;">
                                <div class="progress-bar bg-secondary" style="width:{{ $todoW }}%"></div>
                            </div>
                        </div>
                        <div class="mb-4">
                            <div class="d-flex justify-content-between mb-1">
                                <span class="fs-sm fw-medium"><i class="ti ti-loader me-1"></i>En cours</span>
                                <span class="fw-bold">{{ $tasksByStatus['IN_PROGRESS'] }}</span>
                            </div>
                            <div class="progress" style="height:8px;">
                                <div class="progress-bar bg-warning" style="width:{{ $progressW }}%"></div>
                            </div>
                        </div>
                        <div class="mb-2">
                            <div class="d-flex justify-content-between mb-1">
                                <span class="fs-sm fw-medium"><i class="ti ti-circle-check me-1"></i>Terminées</span>
                                <span class="fw-bold">{{ $tasksByStatus['DONE'] }}</span>
                            </div>
                            <div class="progress" style="height:8px;">
                                <div class="progress-bar bg-success" style="width:{{ $doneW }}%"></div>
                            </div>
                        </div>
                        <div class="border-top pt-3 mt-3 text-center">
                            <span class="text-muted fs-sm">Total : </span>
                            <span class="fw-bold">{{ $total }} tâche(s)</span>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        {{-- ── Recent Projects ────────────────────────────────── --}}
        <div class="col-12 col-xl-8">
            <div class="card h-100">
                <div class="card-header border-light d-flex align-items-center justify-content-between">
                    <h5 class="card-title mb-0 fw-semibold">
                        <i class="ti ti-layout-kanban me-2 text-primary"></i>Projets récents
                    </h5>
                    <a href="{{ route('projects.index') }}" class="btn btn-sm btn-light">
                        Voir tout <i class="ti ti-arrow-right ms-1"></i>
                    </a>
                </div>
                <div class="card-body p-0">
                    @if($recentProjects->isEmpty())
                        <div class="text-center text-muted py-5">
                            <i class="ti ti-folder-off fs-48 d-block mb-2"></i>
                            Aucun projet enregistré
                        </div>
                    @else
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead class="bg-light bg-opacity-50">
                                    <tr class="text-uppercase fs-xxs">
                                        <th>Projet</th>
                                        <th class="text-center">Statut</th>
                                        <th class="text-center">Tâches</th>
                                        <th>Date fin</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($recentProjects as $p)
                                    <tr>
                                        <td>
                                            <a href="{{ route('projects.show', $p) }}" class="fw-semibold text-reset link-primary">
                                                {{ $p->name }}
                                            </a>
                                        </td>
                                        <td class="text-center">
                                            @if($p->status === 'ACTIF')
                                                <span class="badge badge-soft-success">Actif</span>
                                            @elseif($p->status === 'EN_PAUSE')
                                                <span class="badge badge-soft-warning">En pause</span>
                                            @else
                                                <span class="badge badge-soft-secondary">Terminé</span>
                                            @endif
                                        </td>
                                        <td class="text-center fw-bold">{{ $p->tasks_count }}</td>
                                        <td class="text-muted fs-sm">
                                            {{ $p->end_date ? $p->end_date->format('d/m/Y') : '—' }}
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    {{-- ── Quick Actions ──────────────────────────────────────── --}}
    <div class="row g-3 mt-1">
        <div class="col-12">
            <div class="card">
                <div class="card-header border-light">
                    <h5 class="card-title mb-0 fw-semibold">
                        <i class="ti ti-zap me-2 text-warning"></i>Accès rapide
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row g-2">
                        <div class="col-6 col-md-3">
                            <a href="{{ route('employees.index') }}" class="btn btn-outline-primary w-100">
                                <i class="ti ti-users d-block fs-24 mb-1"></i>
                                <span class="fs-sm">Gérer employés</span>
                            </a>
                        </div>
                        <div class="col-6 col-md-3">
                            <a href="{{ route('projects.index') }}" class="btn btn-outline-info w-100">
                                <i class="ti ti-layout-kanban d-block fs-24 mb-1"></i>
                                <span class="fs-sm">Gérer projets</span>
                            </a>
                        </div>
                        <div class="col-6 col-md-3">
                            <a href="{{ route('tasks.index') }}" class="btn btn-outline-success w-100">
                                <i class="ti ti-checklist d-block fs-24 mb-1"></i>
                                <span class="fs-sm">Gérer tâches</span>
                            </a>
                        </div>
                        @if(auth()->user()->isAdmin())
                        <div class="col-6 col-md-3">
                            <a href="{{ route('users.index') }}" class="btn btn-outline-danger w-100">
                                <i class="ti ti-user-cog d-block fs-24 mb-1"></i>
                                <span class="fs-sm">Gérer utilisateurs</span>
                            </a>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
