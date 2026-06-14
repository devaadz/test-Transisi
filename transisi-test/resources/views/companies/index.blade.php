@extends('layouts.app')

@section('title', 'Companies')

@push('styles')
<style>
    .table td, .table th { vertical-align: middle; }
</style>
@endpush

@section('content')
<div class="container-fluid">
    <div class="row mb-3">
        <div class="col-6">
            <h4>Companies</h4>
        </div>
        <div class="col-6 text-right">
            <button type="button" class="btn btn-sm btn-success" data-toggle="modal" data-target="#exportCompaniesModal">Export Excel</button>
            <a href="{{ route('companies.create') }}" class="btn btn-primary">+ Add Company</a>
        </div>
    </div>

    <div class="card">
        <div class="card-body p-0">
            @if($companies->count() > 0)
                <table class="table table-striped mb-0">
                    <thead>
                        <tr>
                            <th width="80">Logo</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Website</th>
                            <th width="220">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($companies as $company)
                            <tr>
                                <td>
                                    @if($company->logo && Storage::disk('local')->exists($company->logo))
                                        <img src="{{ route('company.logo', $company->logo) }}" alt="Logo" width="50" height="50" style="object-fit: contain;">
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td>{{ $company->name }}</td>
                                <td>{{ $company->email }}</td>
                                <td>
                                    <a href="{{ $company->website }}" target="_blank" rel="noopener noreferrer">
                                        {{ $company->website }}
                                    </a>
                                </td>
                                <td>
                                    <a href="{{ route('companies.show', $company->id) }}" class="btn btn-sm btn-info">View</a>
                                    <a href="{{ route('companies.edit', $company->id) }}" class="btn btn-sm btn-warning">Edit</a>
                                    <form action="{{ route('companies.destroy', $company->id) }}" method="POST" class="d-inline"
                                          onsubmit="return confirm('Are you sure you want to delete this company?')">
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
                <p class="text-muted p-3 mb-0">No companies found. <a href="{{ route('companies.create') }}">Add one now</a>.</p>
            @endif
        </div>
    </div>

    <div class="row mt-3">
        <div class="col-12 d-flex justify-content-center">
            {{ $companies->links() }}
        </div>
    </div>
</div>

{{-- Modal Export Companies --}}
<div class="modal fade" id="exportCompaniesModal" tabindex="-1" role="dialog" aria-labelledby="exportCompaniesModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <form method="GET" action="{{ route('export.companies') }}" class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Export Companies</h5>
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
@endsection
