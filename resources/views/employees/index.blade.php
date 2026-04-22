@extends('layouts.app')

@section('title')
Employés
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
                            <h4 class="page-main-title m-0">Employés</h4>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-12">
                            <div data-table data-table-rows-per-page="8" class="card">
                                <div class="card-header border-light justify-content-between">
                                    <div class="d-flex gap-2">
                                        <div class="app-search">
                                            <input data-table-search type="text" class="form-control" placeholder="Rechercher employé..." />
                                            <i class="ti ti-search app-search-icon text-muted"></i>
                                        </div>
                                        
                                        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addEmployeeModal">
                                            <i class="ti ti-plus me-1"></i>
                                            Nouvel employé
                                        </button>
                                        
                                    </div>
                                </div>

                                <div class="table-responsive">
                                    <table class="table table-custom table-centered table-hover w-100 mb-0">
                                        <thead class="bg-light bg-opacity-25 thead-sm">
                                            <tr class="text-uppercase fs-xxs">
                                                <th data-table-sort>ID</th>
                                                <th data-table-sort>Nom</th>
                                                <th data-table-sort>Email</th>
                                                <th data-table-sort>Téléphone</th>
                                                <th data-table-sort>Département</th>
                                                <th class="text-center">Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($employees as $emp)
                                                <tr>
                                                <td><b>{{$emp->id}}</b></td>
                                                <td>{{$emp->name}}</td>
                                                <td>{{$emp->email}}</td>
                                                <td>{{$emp->phone}}</td>
                                                <td>{{$emp->department ? $emp->department->name : 'N/A'}}</td>
                                                <td class="text-center">
                                                    <div class="d-flex align-items-center justify-content-center gap-1">

                                                        <!-- EDIT BUTTON -->
                                                        <a href="{{ route('employees.edit', $emp->id) }}" 
                                                        class="btn btn-default btn-icon btn-sm">
                                                            <i class="ti ti-edit fs-lg"></i>
                                                        </a>

                                                        <!-- DELETE BUTTON -->
                                                        <form action="{{ route('employees.destroy', $emp->id) }}" method="POST">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" 
                                                                    class="btn btn-danger btn-icon btn-sm"
                                                                    onclick="return confirm('Êtes-vous sûr de vouloir supprimer cet employé ?')">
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
                                        <div data-table-pagination-info="employees"></div>

                                        <div data-table-pagination></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- end col -->
                    </div>
                    <!-- end row -->

                    <!-- Add Employee Modal -->
                    <div class="modal fade" id="addEmployeeModal" tabindex="-1" aria-labelledby="addEmployeeModalLabel" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered modal-lg">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title fw-semibold" id="addEmployeeModalLabel">Ajouter un employé</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>

                                <form id="addEmployeeForm" action="{{ route('employees.store') }}" method="POST">
                                    @csrf
                                    <div class="modal-body">
                                        <div class="row g-3">
                                            <!-- Employee Name -->
                                            <div class="col-md-6">
                                                <label for="employeeName" class="form-label fw-semibold">Nom <span class="text-danger">*</span></label>
                                                <input type="text" id="employeeName" name="name" class="form-control" placeholder="Entrez le nom" required />
                                            </div>

                                            <!-- Email -->
                                            <div class="col-md-6">
                                                <label for="employeeEmail" class="form-label fw-semibold">Email <span class="text-danger">*</span></label>
                                                <input type="email" id="employeeEmail" name="email" class="form-control" placeholder="Email" required>
                                            </div>
                                           
                                            <!-- Phone -->
                                            <div class="col-md-6">
                                                <label for="employeePhone" class="form-label fw-semibold">Téléphone</label>
                                                <input type="text" id="employeePhone" name="phone" class="form-control" placeholder="Téléphone" />
                                            </div>

                                            <!-- Department -->
                                            <div class="col-md-6">
                                                <label for="departmentSelect" class="form-label fw-semibold">Département <span class="text-danger">*</span></label>
                                                <select class="form-control" id="departmentSelect" name="department_id" required>
                                                    <option value="">Sélectionnez un département</option>
                                                    @foreach(\App\Models\Department::all() as $dept)
                                                        <option value="{{ $dept->id }}">{{ $dept->name }}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Annuler</button>
                                        <button type="submit" class="btn btn-primary"><i class="ti ti-device-floppy me-1"></i> Enregistrer</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                    <!-- end modal-->
                </div>
                
@endsection
