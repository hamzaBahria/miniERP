@extends('layouts.app')

@section('title')
Edit Department
@endsection

@section('content')

<div class="card">
    <div class="card-header border-light d-flex justify-content-between align-items-center">
        <h5 class="card-title mb-0">Modifier le Département</h5>
        <a href="{{ route('departments.index') }}" class="btn btn-secondary btn-sm">Retour</a>
    </div>

    <div class="card-body">

        <!-- FORM -->
        <form action="{{ route('departments.update' , $dept->id) }}" method="POST">
            @csrf
            <div class="row g-3">

                <!-- NAME -->
                <div class="col-md-6">
                    <label class="form-label">Nom du Département</label>
                    <input type="text" name="name" class="form-control" value="{{ $dept->name }}" required>
                </div>

                <!-- HEAD -->
                <div class="col-md-6">
                    <label class="form-label">Chef de Département</label>
                    <input type="text" name="head" class="form-control" value="{{ $dept->head }}" required>
                </div>

                <!-- STAFF -->
                <div class="col-md-6">
                    <label class="form-label">Nombre d'Employés</label>
                    <input type="text" name="staff" class="form-control" value="{{ $dept->staff }}" required>
                </div>

            </div>

            <div class="mt-4">
                <button type="submit" class="btn btn-primary">
                    Mettre à jour le Département
                </button>
            </div>

        </form>

    </div>
</div>

@endsection