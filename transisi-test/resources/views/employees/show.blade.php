@extends('layouts.app')

@section('title', 'Employee Detail')

@section('content')
<div class="container-fluid">
    <div class="row mb-3">
        <div class="col-12">
            <a href="{{ route('employees.index') }}" class="btn btn-secondary">&larr; Back to Employees</a>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h5 class="mb-0">Employee Detail</h5>
        </div>
        <div class="card-body">
            <table class="table table-borderless">
                <tr>
                    <th width="200">Name:</th>
                    <td>{{ $employee->name }}</td>
                </tr>
                <tr>
                    <th>Email:</th>
                    <td>{{ $employee->email }}</td>
                </tr>
                <tr>
                    <th>Company:</th>
                    <td>
                        @if($employee->company)
                            <a href="{{ route('companies.show', $employee->company_id) }}">{{ $employee->company->name }}</a>
                        @else
                            <span class="text-muted">-</span>
                        @endif
                    </td>
                </tr>
                <tr>
                    <th>Created:</th>
                    <td>{{ $employee->created_at->format('d M Y H:i') }}</td>
                </tr>
                <tr>
                    <th>Updated:</th>
                    <td>{{ $employee->updated_at->format('d M Y H:i') }}</td>
                </tr>
            </table>
        </div>
        <div class="card-footer">
            <a href="{{ route('employees.edit', $employee->id) }}" class="btn btn-warning">Edit</a>
            <form action="{{ route('employees.destroy', $employee->id) }}" method="POST" class="d-inline"
                  onsubmit="return confirm('Are you sure you want to delete this employee?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger">Delete</button>
            </form>
        </div>
    </div>
</div>
@endsection
