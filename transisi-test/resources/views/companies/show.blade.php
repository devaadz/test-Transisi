@extends('layouts.app')

@section('title', $company->name)

@section('content')
<div class="container-fluid">
    <div class="row mb-3">
        <div class="col-6">
            <a href="{{ route('companies.index') }}" class="btn btn-secondary">&larr; Back to Companies</a>
        </div>
        <div class="col-6 text-right">
            <a href="{{ route('companies.edit', $company->id) }}" class="btn btn-warning">Edit</a>
            <a href="{{ route('companies.export-pdf', $company->id) }}" class="btn btn-danger">Export PDF</a>
            <a href="{{ route('companies.export-excel', $company->id) }}" class="btn btn-success">Export Excel</a>
        </div>
    </div>

    <div class="card mb-4">
        <div class="card-header">
            <h5 class="mb-0">Company Information</h5>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-2">
                    @if($company->logo && Storage::disk('local')->exists($company->logo))
                        <img src="{{ route('company.logo', $company->logo) }}" alt="Logo" width="120" height="120" style="object-fit: contain;">
                    @else
                        <div class="bg-light d-inline-block p-4 rounded">
                            <span class="text-muted">No logo</span>
                        </div>
                    @endif
                </div>
                <div class="col-md-10">
                    <table class="table table-borderless">
                        <tr>
                            <th width="150">Name:</th>
                            <td>{{ $company->name }}</td>
                        </tr>
                        <tr>
                            <th>Email:</th>
                            <td>{{ $company->email }}</td>
                        </tr>
                        <tr>
                            <th>Website:</th>
                            <td><a href="{{ $company->website }}" target="_blank" rel="noopener noreferrer">{{ $company->website }}</a></td>
                        </tr>
                        <tr>
                            <th>Created:</th>
                            <td>{{ $company->created_at->format('d M Y H:i') }}</td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h5 class="mb-0">Employees ({{ $employees->count() }})</h5>
        </div>
        <div class="card-body p-0">
            @if($employees->count() > 0)
                <table class="table table-striped mb-0">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Name</th>
                            <th>Email</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($employees as $index => $employee)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ $employee->name }}</td>
                                <td>{{ $employee->email }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @else
                <p class="text-muted p-3 mb-0">No employees for this company.</p>
            @endif
        </div>
    </div>
</div>
@endsection
