@extends('layouts.app')

@section('title', $project->name)

@section('content')
<div class="container-fluid">

    <div class="page-title-head d-flex align-items-center mb-3">
        <div class="flex-grow-1">
            <h4 class="page-main-title m-0">{{ $project->name }}</h4>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('projects.edit', $project) }}" class="btn btn-light">
                <i class="ti ti-edit me-1"></i>Modifier
            </a>
            <a href="{{ route('projects.index') }}" class="btn btn-light">
                <i class="ti ti-arrow-left me-1"></i>Retour
            </a>
        </div>
    </div>

    <div class="row g-3">
        {{-- Project Info --}}
        <div class="col-12 col-xl-4">
            <div class="card h-100">
                <div class="card-header border-light">
                    <h5 class="card-title mb-0 fw-semibold"><i class="ti ti-info-circle me-2"></i>Informations</h5>
                </div>
                <div class="card-body">
                    <dl class="row mb-0">
                        <dt class="col-5 text-muted fs-sm">Statut</dt>
                        <dd class="col-7">
                            @if($project->status === 'ACTIF')
                                <span class="badge badge-soft-success">Actif</span>
                            @elseif($project->status === 'EN_PAUSE')
                                <span class="badge badge-soft-warning">En pause</span>
                            @else
                                <span class="badge badge-soft-secondary">Terminé</span>
                            @endif
                        </dd>

                        <dt class="col-5 text-muted fs-sm">Description</dt>
                        <dd class="col-7 fs-sm">{{ $project->description ?: '—' }}</dd>

                        <dt class="col-5 text-muted fs-sm">Début</dt>
                        <dd class="col-7 fs-sm">{{ $project->start_date ? $project->start_date->format('d/m/Y') : '—' }}</dd>

                        <dt class="col-5 text-muted fs-sm">Fin</dt>
                        <dd class="col-7 fs-sm">{{ $project->end_date ? $project->end_date->format('d/m/Y') : '—' }}</dd>
                    </dl>
                </div>
            </div>

            <div class="card mt-3">
                <div class="card-header border-light">
                    <h5 class="card-title mb-0 fw-semibold"><i class="ti ti-users me-2"></i>Équipe ({{ $project->employees->count() }})</h5>
                </div>
                <div class="card-body">
                    @forelse($project->employees as $emp)
                        <div class="d-flex align-items-center gap-2 mb-2">
                            <span class="avatar-sm rounded-circle bg-primary-subtle text-primary d-flex align-items-center justify-content-center fw-bold">
                                {{ strtoupper(substr($emp->name, 0, 1)) }}
                            </span>
                            <div>
                                <div class="fw-medium fs-sm">{{ $emp->name }}</div>
                                <div class="text-muted fs-xs">{{ $emp->email }}</div>
                            </div>
                        </div>
                    @empty
                        <p class="text-muted fs-sm mb-0">Aucun employé assigné.</p>
                    @endforelse
                </div>
            </div>
        </div>

        {{-- Tasks --}}
        <div class="col-12 col-xl-8">
            <div class="card">
                <div class="card-header border-light d-flex align-items-center justify-content-between">
                    <h5 class="card-title mb-0 fw-semibold"><i class="ti ti-checklist me-2"></i>Tâches ({{ $project->tasks->count() }})</h5>
                    <a href="{{ route('tasks.index') }}?project={{ $project->id }}" class="btn btn-sm btn-primary">
                        <i class="ti ti-plus me-1"></i>Ajouter une tâche
                    </a>
                </div>
                <div class="card-body p-0">
                    @if($project->tasks->isEmpty())
                        <div class="text-center text-muted py-4">
                            <i class="ti ti-clipboard-off fs-48 d-block mb-2"></i>
                            Aucune tâche pour ce projet
                        </div>
                    @else
                        {{-- Kanban columns --}}
                        <div class="row g-2 p-3">
                            @foreach(['TODO' => ['label'=>'À faire','color'=>'secondary'], 'IN_PROGRESS' => ['label'=>'En cours','color'=>'warning'], 'DONE' => ['label'=>'Terminé','color'=>'success']] as $status => $cfg)
                            <div class="col-12 col-md-4">
                                <div class="bg-light rounded p-2">
                                    <div class="d-flex align-items-center gap-2 mb-2">
                                        <span class="badge bg-{{ $cfg['color'] }}">{{ $cfg['label'] }}</span>
                                        <span class="badge bg-secondary-subtle text-secondary">
                                            {{ $project->tasks->where('status', $status)->count() }}
                                        </span>
                                    </div>
                                    @foreach($project->tasks->where('status', $status) as $task)
                                    <div class="card mb-2 border-0 shadow-sm">
                                        <div class="card-body p-2">
                                            <div class="fw-semibold fs-sm">{{ $task->title }}</div>
                                            <div class="text-muted fs-xs mt-1">{{ $task->description }}</div>
                                            @if($task->employee)
                                                <div class="mt-2 d-flex align-items-center gap-1">
                                                    <span class="avatar-xs rounded-circle bg-primary-subtle text-primary d-inline-flex align-items-center justify-content-center fw-bold fs-xs">
                                                        {{ strtoupper(substr($task->employee->name, 0, 1)) }}
                                                    </span>
                                                    <span class="fs-xs text-muted">{{ $task->employee->name }}</span>
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                    @endforeach
                                </div>
                            </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
