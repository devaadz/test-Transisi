@extends('layouts.app')

@section('title', 'Import Employees')

@section('content')
<div class="container-fluid">
    <div class="row mb-3">
        <div class="col-12">
            <a href="{{ route('employees.index') }}" class="btn btn-secondary">&larr; Back to Employees</a>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h5 class="mb-0">Import Employees from Excel</h5>
        </div>
        <div class="card-body">
            <div class="alert alert-info">
                <strong>Instructions:</strong>
                <ul class="mb-0">
                    <li>Upload an Excel file (.xlsx, .xls, or .csv)</li>
                    <li>The file must contain columns: <code>name</code>, <code>email</code>, <code>company</code></li>
                    <li><strong>company</strong> is the company name (not ID). If the company doesn't exist, it will be created automatically.</li>
                    <li>Minimum 100 records recommended</li>
                    <li>Data will be imported in chunks of 10 records</li>
                </ul>
            </div>

            <form action="{{ route('employees.import.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="form-group">
                    <label for="file">Excel File <span class="text-danger">*</span></label>
                    <input type="file" name="file" id="file" class="form-control-file @error('file') is-invalid @enderror"
                           accept=".xlsx,.xls,.csv" required>
                    @error('file')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>

                <button type="submit" class="btn btn-primary">Import</button>
            </form>
        </div>
    </div>

    <div class="card mt-4">
        <div class="card-header">
            <h5 class="mb-0">Sample Format</h5>
        </div>
        <div class="card-body">
            <p>Prepare your Excel file with the following columns:</p>
            <table class="table table-bordered" style="max-width: 600px;">
                <thead class="bg-light">
                    <tr>
                        <th>name</th>
                        <th>email</th>
                        <th>company</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>John Doe</td>
                        <td>john@example.com</td>
                        <td>Transisi Teknologi</td>
                    </tr>
                    <tr>
                        <td>Jane Smith</td>
                        <td>jane@example.com</td>
                        <td>Digital Solutions</td>
                    </tr>
                </tbody>
            </table>
            <small class="text-muted">
                The first row must be the header row. The <code>company</code> column uses the company name.
                If the company name doesn't exist in the database, it will be created automatically.
            </small>
        </div>
    </div>
</div>
@endsection
