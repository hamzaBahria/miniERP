@extends('layouts.app')

@section('title', 'Modifier projet')

@section('content')
<div class="container-fluid">
    <div class="page-title-head d-flex align-items-center mb-3">
        <div class="flex-grow-1">
            <h4 class="page-main-title m-0">Modifier : {{ $project->name }}</h4>
        </div>
        <a href="{{ route('projects.index') }}" class="btn btn-light">
            <i class="ti ti-arrow-left me-1"></i>Retour
        </a>
    </div>

    <div class="row justify-content-center">
        <div class="col-12 col-xl-8">
            <div class="card">
                <div class="card-body">

                    @if($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach($errors->all() as $e)
                                    <li>{{ $e }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('projects.update', $project) }}" method="POST">
                        @csrf @method('PUT')
                        <div class="row g-3">

                            <div class="col-12">
                                <label class="form-label fw-semibold">Nom du projet <span class="text-danger">*</span></label>
                                <input type="text" name="name" class="form-control"
                                       value="{{ old('name', $project->name) }}" required />
                            </div>

                            <div class="col-12">
                                <label class="form-label fw-semibold">Description</label>
                                <textarea name="description" class="form-control" rows="3">{{ old('description', $project->description) }}</textarea>
                            </div>

                            <div class="col-md-4">
                                <label class="form-label fw-semibold">Statut <span class="text-danger">*</span></label>
                                <select name="status" class="form-control" required>
                                    <option value="ACTIF"    {{ old('status', $project->status) === 'ACTIF'    ? 'selected' : '' }}>Actif</option>
                                    <option value="EN_PAUSE" {{ old('status', $project->status) === 'EN_PAUSE' ? 'selected' : '' }}>En pause</option>
                                    <option value="TERMINE"  {{ old('status', $project->status) === 'TERMINE'  ? 'selected' : '' }}>Terminé</option>
                                </select>
                            </div>

                            <div class="col-md-4">
                                <label class="form-label fw-semibold">Date de début</label>
                                <input type="date" name="start_date" class="form-control"
                                       value="{{ old('start_date', $project->start_date ? $project->start_date->format('Y-m-d') : '') }}" />
                            </div>

                            <div class="col-md-4">
                                <label class="form-label fw-semibold">Date de fin</label>
                                <input type="date" name="end_date" class="form-control"
                                       value="{{ old('end_date', $project->end_date ? $project->end_date->format('Y-m-d') : '') }}" />
                            </div>

                            <div class="col-12">
                                <label class="form-label fw-semibold">Employés assignés</label>
                                <div class="row g-2">
                                    @foreach($employees as $emp)
                                    <div class="col-6 col-md-4 col-lg-3">
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox"
                                                   name="employees[]" value="{{ $emp->id }}"
                                                   id="emp_{{ $emp->id }}"
                                                   {{ in_array($emp->id, old('employees', $assignedIds)) ? 'checked' : '' }}>
                                            <label class="form-check-label" for="emp_{{ $emp->id }}">
                                                {{ $emp->name }}
                                            </label>
                                        </div>
                                    </div>
                                    @endforeach
                                </div>
                            </div>

                            <div class="col-12 border-top pt-3 d-flex justify-content-end gap-2">
                                <a href="{{ route('projects.index') }}" class="btn btn-light">Annuler</a>
                                <button type="submit" class="btn btn-primary">
                                    <i class="ti ti-device-floppy me-1"></i>Mettre à jour
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
