@extends('layouts.app')

@section('title', 'Create Company')

@section('content')
<div class="container-fluid">
    <div class="row mb-3">
        <div class="col-12">
            <a href="{{ route('companies.index') }}" class="btn btn-secondary">&larr; Back to Companies</a>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h5 class="mb-0">Create Company</h5>
        </div>
        <div class="card-body">
            <form action="{{ route('companies.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="form-group">
                    <label for="name">Company Name <span class="text-danger">*</span></label>
                    <input type="text" name="name" id="name" class="form-control @error('name') is-invalid @enderror"
                           value="{{ old('name') }}" required>
                    @error('name')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="email">Email <span class="text-danger">*</span></label>
                    <input type="email" name="email" id="email" class="form-control @error('email') is-invalid @enderror"
                           value="{{ old('email') }}" required>
                    @error('email')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="website">Website <span class="text-danger">*</span></label>
                    <input type="url" name="website" id="website" class="form-control @error('website') is-invalid @enderror"
                           value="{{ old('website') }}" required placeholder="https://example.com">
                    @error('website')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="logo">Logo (PNG, min 100x100px, max 2MB) <span class="text-danger">*</span></label>
                    <input type="file" name="logo" id="logo" class="form-control-file @error('logo') is-invalid @enderror"
                           accept="image/png" required>
                    @error('logo')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                    <small class="form-text text-muted">Upload a PNG file with minimum dimensions of 100x100 pixels.</small>
                </div>

                <button type="submit" class="btn btn-primary">Save Company</button>
            </form>
        </div>
    </div>
</div>
@endsection
