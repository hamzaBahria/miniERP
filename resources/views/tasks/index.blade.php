@extends('layouts.app')

@section('title', 'Taches')

@section('content')
    <div class="container-fluid">

        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show">
                <i class="ti ti-circle-check me-2"></i>{{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <div class="page-title-head d-flex align-items-center mb-3">
            <div class="flex-grow-1">
                <h4 class="page-main-title m-0">{{ auth()->user()->isAdmin() ? 'Gestion des taches' : 'Mes taches' }}</h4>
            </div>
            @if(auth()->user()->isAdmin())
                <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addTaskModal">
                    <i class="ti ti-plus me-1"></i>Nouvelle tache
                </button>
            @endif
        </div>

        <div class="row g-3">
            @foreach(['TODO' => ['label' => 'A faire', 'color' => 'secondary', 'icon' => 'ti-list'], 'IN_PROGRESS' => ['label' => 'En cours', 'color' => 'warning', 'icon' => 'ti-loader'], 'DONE' => ['label' => 'Termine', 'color' => 'success', 'icon' => 'ti-circle-check']] as $status => $cfg)
                <div class="col-12 col-md-4">
                    <div class="card border-top border-3 border-{{ $cfg['color'] }}">
                        <div class="card-header border-light d-flex align-items-center gap-2">
                            <i class="ti {{ $cfg['icon'] }} text-{{ $cfg['color'] }} fs-lg"></i>
                            <span class="fw-semibold">{{ $cfg['label'] }}</span>
                            <span class="badge bg-{{ $cfg['color'] }}-subtle text-{{ $cfg['color'] }} ms-auto">
                                {{ $tasks->where('status', $status)->count() }}
                            </span>
                        </div>
                        <div class="card-body p-2" style="min-height:200px;">
                            @foreach($tasks->where('status', $status) as $task)
                                <div class="card mb-2 border-0 shadow-sm task-card">
                                    <div class="card-body p-3">
                                        <div class="d-flex align-items-start justify-content-between">
                                            <div class="flex-grow-1">
                                                <h6 class="fw-semibold mb-1">{{ $task->title }}</h6>
                                                @if($task->description)
                                                    <p class="text-muted fs-xs mb-2">{{ $task->description }}</p>
                                                @endif
                                                <div class="d-flex flex-wrap gap-2 fs-xs text-muted">
                                                    @if($task->project)
                                                        <span><i class="ti ti-layout-kanban me-1"></i>{{ $task->project->name }}</span>
                                                    @endif
                                                    @if($task->employee)
                                                        <span><i class="ti ti-user me-1"></i>{{ $task->employee->name }}</span>
                                                    @endif
                                                </div>
                                            </div>
                                            @if(auth()->user()->isAdmin())
                                                <div class="d-flex gap-1 ms-2 flex-shrink-0">
                                                    <button class="btn btn-xs btn-default btn-icon" data-bs-toggle="modal"
                                                        data-bs-target="#editTaskModal" data-id="{{ $task->id }}"
                                                        data-title="{{ $task->title }}" data-description="{{ $task->description }}"
                                                        data-status="{{ $task->status }}" data-project="{{ $task->project_id }}"
                                                        data-employee="{{ $task->employee_id }}" title="Modifier">
                                                        <i class="ti ti-edit"></i>
                                                    </button>
                                                    <form action="{{ route('tasks.destroy', $task) }}" method="POST">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-xs btn-danger btn-icon"
                                                            onclick="return confirm('Supprimer cette tache ?')" title="Supprimer">
                                                            <i class="ti ti-trash"></i>
                                                        </button>
                                                    </form>
                                                </div>
                                            @endif
                                        </div>

                                        <div class="mt-2 border-top pt-2">
                                            <form action="{{ route('tasks.updateStatus', $task) }}" method="POST"
                                                class="d-flex gap-1 flex-wrap">
                                                @csrf
                                                @method('PATCH')
                                                @foreach(['TODO' => 'A faire', 'IN_PROGRESS' => 'En cours', 'DONE' => 'Termine'] as $s => $sl)
                                                    @if($s !== $status)
                                                        <button type="submit" name="status" value="{{ $s }}"
                                                            class="btn btn-xs btn-outline-{{ $s === 'TODO' ? 'secondary' : ($s === 'IN_PROGRESS' ? 'warning' : 'success') }}">
                                                            -> {{ $sl }}
                                                        </button>
                                                    @endif
                                                @endforeach
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        @if(auth()->user()->isAdmin())
            <div class="modal fade" id="addTaskModal" tabindex="-1">
                <div class="modal-dialog modal-dialog-centered modal-lg">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title fw-semibold">Nouvelle tache</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <form action="{{ route('tasks.store') }}" method="POST">
                            @csrf
                            <div class="modal-body">
                                <div class="row g-3">
                                    <div class="col-12">
                                        <label class="form-label fw-semibold">Titre <span class="text-danger">*</span></label>
                                        <input type="text" name="title" class="form-control" placeholder="Titre de la tache" required />
                                    </div>
                                    <div class="col-12">
                                        <label class="form-label fw-semibold">Description</label>
                                        <textarea name="description" class="form-control" rows="2" placeholder="Description..."></textarea>
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label fw-semibold">Statut <span class="text-danger">*</span></label>
                                        <select name="status" class="form-control" required>
                                            <option value="TODO">A faire</option>
                                            <option value="IN_PROGRESS">En cours</option>
                                            <option value="DONE">Termine</option>
                                        </select>
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label fw-semibold">Projet <span class="text-danger">*</span></label>
                                        <select name="project_id" class="form-control" required>
                                            <option value="">-- Choisir --</option>
                                            @foreach($projects as $p)
                                                <option value="{{ $p->id }}" {{ request('project') == $p->id ? 'selected' : '' }}>
                                                    {{ $p->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label fw-semibold">Employe <span class="text-danger">*</span></label>
                                        <select name="employee_id" class="form-control" required>
                                            <option value="">-- Choisir --</option>
                                            @foreach($employees as $emp)
                                                <option value="{{ $emp->id }}">{{ $emp->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Annuler</button>
                                <button type="submit" class="btn btn-primary">
                                    <i class="ti ti-device-floppy me-1"></i>Enregistrer
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <div class="modal fade" id="editTaskModal" tabindex="-1">
                <div class="modal-dialog modal-dialog-centered modal-lg">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title fw-semibold">Modifier la tache</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <form id="editTaskForm" action="" method="POST">
                            @csrf
                            @method('PUT')
                            <div class="modal-body">
                                <div class="row g-3">
                                    <div class="col-12">
                                        <label class="form-label fw-semibold">Titre <span class="text-danger">*</span></label>
                                        <input type="text" name="title" id="edit_title" class="form-control" required />
                                    </div>
                                    <div class="col-12">
                                        <label class="form-label fw-semibold">Description</label>
                                        <textarea name="description" id="edit_description" class="form-control" rows="2"></textarea>
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label fw-semibold">Statut <span class="text-danger">*</span></label>
                                        <select name="status" id="edit_status" class="form-control" required>
                                            <option value="TODO">A faire</option>
                                            <option value="IN_PROGRESS">En cours</option>
                                            <option value="DONE">Termine</option>
                                        </select>
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label fw-semibold">Projet <span class="text-danger">*</span></label>
                                        <select name="project_id" id="edit_project" class="form-control" required>
                                            <option value="">-- Choisir --</option>
                                            @foreach($projects as $p)
                                                <option value="{{ $p->id }}">{{ $p->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label fw-semibold">Employe <span class="text-danger">*</span></label>
                                        <select name="employee_id" id="edit_employee" class="form-control" required>
                                            <option value="">-- Choisir --</option>
                                            @foreach($employees as $emp)
                                                <option value="{{ $emp->id }}">{{ $emp->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Annuler</button>
                                <button type="submit" class="btn btn-primary">
                                    <i class="ti ti-device-floppy me-1"></i>Mettre a jour
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        @endif
    </div>

    @if(auth()->user()->isAdmin())
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                var editModal = document.getElementById('editTaskModal');
                editModal.addEventListener('show.bs.modal', function (event) {
                    var btn = event.relatedTarget;
                    var id = btn.getAttribute('data-id');
                    document.getElementById('editTaskForm').action = '/tasks/' + id;
                    document.getElementById('edit_title').value = btn.getAttribute('data-title');
                    document.getElementById('edit_description').value = btn.getAttribute('data-description');
                    document.getElementById('edit_status').value = btn.getAttribute('data-status');
                    document.getElementById('edit_project').value = btn.getAttribute('data-project');
                    document.getElementById('edit_employee').value = btn.getAttribute('data-employee');
                });
            });
        </script>
    @endif
@endsection
