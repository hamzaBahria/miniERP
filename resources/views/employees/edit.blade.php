@extends('layouts.app')

@section('title')
Modifier Employe
@endsection

@section('content')

<div class="card">
    <div class="card-header border-light d-flex justify-content-between align-items-center">
        <h5 class="card-title mb-0">Modifier Employe</h5>
        <a href="{{ route('employees.index') }}" class="btn btn-secondary btn-sm">Retour</a>
    </div>

    <div class="card-body">
        <form action="{{ route('employees.update' , $employee->id) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Nom <span class="text-danger">*</span></label>
                    <input type="text" name="name" class="form-control" value="{{ old('name', $employee->name) }}" required>
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold">Email <span class="text-danger">*</span></label>
                    <input type="email" name="email" class="form-control" value="{{ old('email', $employee->email) }}" required>
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold">Telephone</label>
                    <input type="text" name="phone" class="form-control" value="{{ old('phone', $employee->phone) }}">
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold">Departement <span class="text-danger">*</span></label>
                    <select name="department_id" class="form-control" required>
                        <option value="">Selectionnez un departement</option>
                        @foreach($departments as $dept)
                            <option value="{{ $dept->id }}" {{ old('department_id', $employee->department_id) == $dept->id ? 'selected' : '' }}>
                                {{ $dept->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold">Nouveau mot de passe</label>
                    <input type="password" name="password" class="form-control">
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold">Confirmer le mot de passe</label>
                    <input type="password" name="password_confirmation" class="form-control">
                </div>
            </div>

            <div class="mt-4">
                <button type="submit" class="btn btn-primary">
                    Mettre a jour l'employe
                </button>
            </div>
        </form>
    </div>
</div>

@endsection
