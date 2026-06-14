@extends('layouts.app')

@section('title', 'Employees')

@push('styles')
<style>
    .table td, .table th { vertical-align: middle; }
</style>
@endpush

@section('content')
<div class="container-fluid">
    <div class="row mb-3">
        <div class="col-6">
            <h4>Employees ({{ $employees->total() }})</h4>
        </div>
        <div class="col-6 text-right">
            <button type="button" class="btn btn-sm btn-info" data-toggle="modal" data-target="#exportEmployeesModal">Export Excel</button>
            <a href="{{ route('employees.import.index') }}" class="btn btn-success">Import Excel</a>
            <a href="{{ route('employees.create') }}" class="btn btn-primary">+ Add Employee</a>
        </div>
    </div>

    <div class="card">
        <div class="card-body p-0">
            @if($employees->count() > 0)
                <table class="table table-striped mb-0">
                    <thead>
                        <tr>
                            <th width="60">No</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Company</th>
                            <th width="220">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($employees as $index => $employee)
                            <tr>
                                <td>{{ $employees->firstItem() + $index }}</td>
                                <td>{{ $employee->name }}</td>
                                <td>{{ $employee->email }}</td>
                                <td>{{ $employee->company->name ?? '-' }}</td>
                                <td>
                                    <a href="{{ route('employees.show', $employee->id) }}" class="btn btn-sm btn-info">View</a>
                                    <a href="{{ route('employees.edit', $employee->id) }}" class="btn btn-sm btn-warning">Edit</a>
                                    <form action="{{ route('employees.destroy', $employee->id) }}" method="POST" class="d-inline"
                                          onsubmit="return confirm('Are you sure you want to delete this employee?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @else
                <p class="text-muted p-3 mb-0">No employees found. <a href="{{ route('employees.create') }}">Add one now</a>.</p>
            @endif
        </div>
    </div>

    <div class="row mt-3">
        <div class="col-12 d-flex justify-content-center">
            {{ $employees->links() }}
        </div>
    </div>
</div>

{{-- Modal Export Employees --}}
<div class="modal fade" id="exportEmployeesModal" tabindex="-1" role="dialog" aria-labelledby="exportEmployeesModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <form method="GET" action="{{ route('export.employees') }}" class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Export Employees</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <div class="form-group">
          <label for="e_company_id">Company</label>
          <select name="company_id" id="e_company_id" class="form-control">
            <option value="">All Companies</option>
            @foreach($allCompanies as $comp)
              <option value="{{ $comp->id }}">{{ $comp->name }}</option>
            @endforeach
          </select>
        </div>
        <div class="form-group">
          <label for="e_date_from">Date From</label>
          <input type="date" name="date_from" id="e_date_from" class="form-control">
        </div>
        <div class="form-group">
          <label for="e_date_to">Date To</label>
          <input type="date" name="date_to" id="e_date_to" class="form-control">
        </div>
      </div>
      <div class="modal-footer">
        <a href="{{ route('export.employees') }}" class="btn btn-info">Export All</a>
        <button type="submit" class="btn btn-primary">Export with Filter</button>
      </div>
    </form>
  </div>
</div>
@endsection
