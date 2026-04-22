@extends('layouts.app')

@section('title', 'Modifier l\'utilisateur')

@section('content')
<div class="container-fluid">
    <div class="page-title-head d-flex align-items-center mb-3">
        <div class="flex-grow-1">
            <h4 class="page-main-title m-0">Modifier : {{ $user->name }}</h4>
        </div>
        <a href="{{ route('users.index') }}" class="btn btn-light">
            <i class="ti ti-arrow-left me-1"></i>Retour
        </a>
    </div>

    <div class="row justify-content-center">
        <div class="col-12 col-xl-6">
            <div class="card">
                <div class="card-body">
                    @if($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach($errors->all() as $e) <li>{{ $e }}</li> @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('users.update', $user) }}" method="POST">
                        @csrf @method('PUT')
                        <div class="row g-3">
                            <div class="col-12">
                                <label class="form-label fw-semibold">Nom <span class="text-danger">*</span></label>
                                <input type="text" name="name" class="form-control" value="{{ old('name', $user->name) }}" required />
                            </div>
                            <div class="col-12">
                                <label class="form-label fw-semibold">Email <span class="text-danger">*</span></label>
                                <input type="email" name="email" class="form-control" value="{{ old('email', $user->email) }}" required />
                            </div>
                            <div class="col-12">
                                <label class="form-label fw-semibold">Rôle <span class="text-danger">*</span></label>
                                <select name="role" class="form-control" required>
                                    <option value="EMPLOYE" {{ old('role', $user->role) === 'EMPLOYE' ? 'selected' : '' }}>Employé</option>
                                    <option value="ADMIN"   {{ old('role', $user->role) === 'ADMIN'   ? 'selected' : '' }}>Administrateur</option>
                                </select>
                            </div>
                            <div class="col-12">
                                <p class="text-muted fs-sm mb-2">
                                    <i class="ti ti-info-circle me-1"></i>
                                    Laissez vide pour conserver le mot de passe actuel.
                                </p>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Nouveau mot de passe</label>
                                <input type="password" name="password" class="form-control" />
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Confirmer</label>
                                <input type="password" name="password_confirmation" class="form-control" />
                            </div>
                            <div class="col-12 border-top pt-3 d-flex justify-content-end gap-2">
                                <a href="{{ route('users.index') }}" class="btn btn-light">Annuler</a>
                                <button type="submit" class="btn btn-primary">
                                    <i class="ti ti-device-floppy me-1"></i>Enregistrer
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
