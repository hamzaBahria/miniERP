@extends('layouts.app')

@section('title')
Modifier Employé
@endsection

@section('content')

<div class="card">
    <div class="card-header border-light d-flex justify-content-between align-items-center">
        <h5 class="card-title mb-0">Modifier Employé</h5>
        <a href="{{ route('employees.index') }}" class="btn btn-secondary btn-sm">Retour</a>
    </div>

    <div class="card-body">

        <!-- FORM -->
        <form action="{{ route('employees.update' , $employee->id) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="row g-3">

                <!-- NAME -->
                <div class="col-md-6">
                    <label class="form-label form-label fw-semibold">Nom <span class="text-danger">*</span></label>
                    <input type="text" name="name" class="form-control" value="{{ old('name', $employee->name) }}" required>
                </div>

                <!-- EMAIL -->
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Email <span class="text-danger">*</span></label>
                    <input type="email" name="email" class="form-control" value="{{ old('email', $employee->email) }}" required>
                </div>

                <!-- PHONE -->
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Téléphone</label>
                    <input type="text" name="phone" class="form-control" value="{{ old('phone', $employee->phone) }}">
                </div>

                <!-- DEPARTMENT -->
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Département <span class="text-danger">*</span></label>
                    <select name="department_id" class="form-control" required>
                        <option value="">Sélectionnez un département</option>
                        @foreach($departments as $dept)
                            <option value="{{ $dept->id }}" {{ old('department_id', $employee->department_id) == $dept->id ? 'selected' : '' }}>
                                {{ $dept->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

            </div>

            <div class="mt-4">
                <button type="submit" class="btn btn-primary">
                    Mettre à jour l'employé
                </button>
            </div>

        </form>

    </div>
</div>

@endsection
