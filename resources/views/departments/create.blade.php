@extends('layouts.app')

@section('title')
Create Department
@endsection

@section('content')

<div class="card">
    <div class="card-header">
        <h5 class="card-title">Create Department</h5>
    </div>

    <div class="card-body">

        <!-- SUCCESS MESSAGE -->
        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        <!-- FORM -->
        <form action="{{ route('departments.store') }}" method="POST">
            @csrf

            <div class="row g-3">

                <!-- NAME -->
                <div class="col-md-6">
                    <label class="form-label">Department Name</label>
                    <input type="text" name="name" class="form-control" placeholder="Enter department name" required>
                </div>

                <!-- HEAD -->
                <div class="col-md-6">
                    <label class="form-label">Department Head</label>
                    <input type="text" name="head" class="form-control" placeholder="Enter head of department" required>
                </div>

                <!-- STAFF -->
                <div class="col-md-6">
                    <label class="form-label">Staff Number</label>
                    <input type="text" name="staff" class="form-control" placeholder="Number of staff" required>
                </div>

            </div>

            <div class="mt-4">
                <button type="submit" class="btn btn-primary">
                    Create Department
                </button>
            </div>

        </form>

    </div>
</div>

@endsection