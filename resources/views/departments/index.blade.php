@extends('layouts.app')

@section('title')
Départements
@endsection

@section('content')
<!-- SUCCESS MESSAGE -->
        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif
                <div class="container-fluid">
                    <div class="page-title-head d-flex align-items-center">
                        <div class="flex-grow-1">
                            <h4 class="page-main-title m-0">Départements</h4>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-12">
                            <div data-table data-table-rows-per-page="8" class="card">
                                <div class="card-header border-light justify-content-between">
                                    <div class="d-flex gap-2">
                                        <div class="app-search">
                                            <input data-table-search type="text" class="form-control" placeholder="Rechercher un département..." />
                                            <i class="ti ti-search app-search-icon text-muted"></i>
                                        </div>
                                        
                                        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addDepartmentModal">
                                            <i class="ti ti-plus me-1"></i>
                                            Nouveau Département
                                        </button>
                                        
                                    </div>
                                </div>

                                <div class="table-responsive">
                                    <table class="table table-custom table-centered table-hover w-100 mb-0">
                                        <thead class="bg-light bg-opacity-25 thead-sm">
                                            <tr class="text-uppercase fs-xxs">
                                                <th data-table-sort>ID Département</th>
                                                <th data-table-sort>Nom du Département</th>
                                                <th>Chef de Département</th>
                                                <th data-table-sort>Total Employés</th>
                                                <th data-table-sort>Créé le</th>
                                                <th class="text-center">Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($departments as $dept)
                                                <tr>
                                                <td><b>{{$dept->id}}</b></td>
                                                <td>{{$dept->name}}</td>
                                                <td>
                                                    <div class="d-flex align-items-center gap-2">
                                                        <div class="avatar avatar-xs"><img src="assets/images/users/user-3.jpg" class="img-fluid rounded-circle" alt="" /></div>
                                                        <span>{{$dept->head}}</span>
                                                    </div>
                                                </td>
                                                <td>{{$dept->staff}}</td>
                                                <td>{{$dept->created_at}}</td>
                                                <td class="text-center">
                                                    <div class="d-flex align-items-center justify-content-center gap-1">

                                                        <!-- EDIT BUTTON -->
                                                        <a href="{{ route('departments.edit', $dept->id) }}" 
                                                        class="btn btn-default btn-icon btn-sm">
                                                            <i class="ti ti-edit fs-lg"></i>
                                                        </a>

                                                        <!-- DELETE BUTTON -->
                                                        <form action="{{ route('departments.destroy', $dept->id) }}" method="POST">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" 
                                                                    class="btn btn-danger btn-icon btn-sm"
                                                                    onclick="return confirm('Êtes-vous sûr de vouloir supprimer ce département ?')">
                                                                <i class="ti ti-trash fs-lg"></i>
                                                            </button>
                                                        </form>

                                                    </div>
                                                </td>
                                            </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>

                                <div class="card-footer border-0">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div data-table-pagination-info="departments"></div>

                                        <div data-table-pagination></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- end col -->
                    </div>
                    <!-- end row -->

                    <!-- Add Department Modal -->
                    <div class="modal fade" id="addDepartmentModal" tabindex="-1" aria-labelledby="addDepartmentModalLabel" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered modal-lg">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title fw-semibold" id="addDepartmentModalLabel">Ajouter un nouveau département</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
                                </div>

                                <form id="addDepartmentForm" action="{{ route('departments.store') }}" method="POST">
                                    @csrf
                                    <div class="modal-body">
                                        <div class="row g-3">
                                            <!-- Department Name -->
                                            <div class="col-md-6">
                                                <label for="departmentName" class="form-label fw-semibold">Nom du Département <span class="text-danger">*</span></label>
                                                <input type="text" id="departmentName" name="name" class="form-control" placeholder="Entrez le nom du département" required />
                                            </div>


                                            <!-- Head of Department -->
                                            <div class="col-md-6">
                                                <label for="hodSelect" class="form-label fw-semibold">Chef de Département</label>
                                                <input type="text" name="head" class="form-control" placeholder="Entrez le nom du chef de département" required>
                                            </div>

                                           

                                            <!-- Total Staff -->
                                            <div class="col-md-6">
                                                <label for="totalStaff" class="form-label fw-semibold">Total Employés</label>
                                                <input type="number" id="totalStaff" name="staff" class="form-control" placeholder="ex: 15" min="1" />
                                            </div>
                                        </div>
                                    </div>

                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Annuler</button>
                                        <button type="submit" class="btn btn-primary"><i class="ti ti-device-floppy me-1"></i> Enregistrer le département</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>

                    <!-- end modal-->
                </div>
                
@endsection
