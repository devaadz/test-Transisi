@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-6">
            <h4 class="mb-4">Dashboard</h4>
        </div>
        <div class="col-6 text-right mb-4">
            <button type="button" class="btn btn-sm btn-success" data-toggle="modal" data-target="#exportCompaniesModal">Export Companies Excel</button>
            <button type="button" class="btn btn-sm btn-info" data-toggle="modal" data-target="#exportEmployeesModal">Export Employees Excel</button>
        </div>
    </div>

    <div class="row mb-4">
        <div class="col-md-6">
            <div class="card text-white bg-primary mb-3">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h5 class="card-title mb-0">Total Companies</h5>
                            <p class="display-4 mt-2 mb-0">{{ $totalCompanies }}</p>
                        </div>
                        <span class="display-4 opacity-50">🏢</span>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card text-white bg-success mb-3">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h5 class="card-title mb-0">Total Employees</h5>
                            <p class="display-4 mt-2 mb-0">{{ $totalEmployees }}</p>
                        </div>
                        <span class="display-4 opacity-50">👥</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-6">
            <div class="card mb-4">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Latest Companies</h5>
                    <a href="{{ route('companies.index') }}" class="btn btn-sm btn-primary">View All</a>
                </div>
                <div class="card-body p-0">
                    @if($latestCompanies->count() > 0)
                        <table class="table table-striped mb-0">
                            <thead>
                                <tr>
                                    <th>Name</th>
                                    <th>Email</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($latestCompanies as $company)
                                    <tr>
                                        <td>{{ $company->name }}</td>
                                        <td>{{ $company->email }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    @else
                        <p class="text-muted p-3 mb-0">No companies yet.</p>
                    @endif
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card mb-4">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Latest Employees</h5>
                    <a href="{{ route('employees.index') }}" class="btn btn-sm btn-primary">View All</a>
                </div>
                <div class="card-body p-0">
                    @if($latestEmployees->count() > 0)
                        <table class="table table-striped mb-0">
                            <thead>
                                <tr>
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th>Company</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($latestEmployees as $employee)
                                    <tr>
                                        <td>{{ $employee->name }}</td>
                                        <td>{{ $employee->email }}</td>
                                        <td>{{ $employee->company->name ?? '-' }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    @else
                        <p class="text-muted p-3 mb-0">No employees yet.</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Modal Export Companies --}}
<div class="modal fade" id="exportCompaniesModal" tabindex="-1" role="dialog" aria-labelledby="exportCompaniesModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <form method="GET" action="{{ route('export.companies') }}" class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exportCompaniesModalLabel">Export Companies</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <div class="form-group">
          <label for="c_date_from">Date From</label>
          <input type="date" name="date_from" id="c_date_from" class="form-control">
        </div>
        <div class="form-group">
          <label for="c_date_to">Date To</label>
          <input type="date" name="date_to" id="c_date_to" class="form-control">
        </div>
      </div>
      <div class="modal-footer">
        <a href="{{ route('export.companies') }}" class="btn btn-success">Export All</a>
        <button type="submit" class="btn btn-primary">Export with Filter</button>
      </div>
    </form>
  </div>
</div>

{{-- Modal Export Employees --}}
<div class="modal fade" id="exportEmployeesModal" tabindex="-1" role="dialog" aria-labelledby="exportEmployeesModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <form method="GET" action="{{ route('export.employees') }}" class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exportEmployeesModalLabel">Export Employees</h5>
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
