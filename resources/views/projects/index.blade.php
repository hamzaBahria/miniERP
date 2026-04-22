@extends('layouts.app')

@section('title', 'Projets')

@section('content')
<div class="container-fluid">

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="ti ti-circle-check me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="page-title-head d-flex align-items-center mb-3">
        <div class="flex-grow-1">
            <h4 class="page-main-title m-0">Projets</h4>
        </div>
        <a href="{{ route('projects.create') }}" class="btn btn-primary">
            <i class="ti ti-plus me-1"></i>Nouveau projet
        </a>
    </div>

    <div class="row g-3">
        @forelse($projects as $project)
        <div class="col-12 col-md-6 col-xl-4">
            <div class="card h-100 border-0 shadow-sm">
                <div class="card-body">
                    <div class="d-flex align-items-start justify-content-between mb-2">
                        <div>
                            <h5 class="fw-semibold mb-1">
                                <a href="{{ route('projects.show', $project) }}" class="text-reset link-primary">
                                    {{ $project->name }}
                                </a>
                            </h5>
                            <p class="text-muted fs-sm mb-0">{{ Str::limit($project->description, 80) ?: '—' }}</p>
                        </div>
                        @if($project->status === 'ACTIF')
                            <span class="badge badge-soft-success ms-2 flex-shrink-0">Actif</span>
                        @elseif($project->status === 'EN_PAUSE')
                            <span class="badge badge-soft-warning ms-2 flex-shrink-0">En pause</span>
                        @else
                            <span class="badge badge-soft-secondary ms-2 flex-shrink-0">Terminé</span>
                        @endif
                    </div>

                    <div class="d-flex gap-3 my-3 fs-sm text-muted">
                        <span><i class="ti ti-calendar-event me-1"></i>
                            {{ $project->start_date ? $project->start_date->format('d/m/Y') : '—' }}
                        </span>
                        <span><i class="ti ti-calendar-due me-1"></i>
                            {{ $project->end_date ? $project->end_date->format('d/m/Y') : '—' }}
                        </span>
                    </div>

                    <div class="d-flex align-items-center justify-content-between border-top pt-2 mt-2">
                        <div class="d-flex gap-3 fs-sm text-muted">
                            <span><i class="ti ti-checklist me-1"></i>{{ $project->tasks_count }} tâche(s)</span>
                            <span><i class="ti ti-users me-1"></i>{{ $project->employees->count() }} employé(s)</span>
                        </div>
                        <div class="d-flex gap-1">
                            <a href="{{ route('projects.edit', $project) }}" class="btn btn-sm btn-default btn-icon" title="Modifier">
                                <i class="ti ti-edit"></i>
                            </a>
                            <form action="{{ route('projects.destroy', $project) }}" method="POST">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger btn-icon" title="Supprimer"
                                    onclick="return confirm('Supprimer ce projet ?')">
                                    <i class="ti ti-trash"></i>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @empty
        <div class="col-12">
            <div class="card text-center py-5">
                <div class="card-body">
                    <i class="ti ti-folder-off fs-48 text-muted d-block mb-3"></i>
                    <h5 class="text-muted">Aucun projet enregistré</h5>
                    <a href="{{ route('projects.create') }}" class="btn btn-primary mt-2">
                        <i class="ti ti-plus me-1"></i>Créer le premier projet
                    </a>
                </div>
            </div>
        </div>
        @endforelse
    </div>
</div>
@endsection
