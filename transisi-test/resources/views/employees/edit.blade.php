@extends('layouts.app')

@section('title', 'Edit Employee')

@push('styles')
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<style>
    .select2-container--default .select2-selection--single {
        height: calc(1.6em + 0.75rem + 2px);
        border: 1px solid #ced4da;
        border-radius: 0.25rem;
    }
    .select2-container--default .select2-selection--single .select2-selection__rendered {
        line-height: calc(1.6em + 0.75rem);
        padding-left: 0.75rem;
    }
    .select2-container--default .select2-selection--single .select2-selection__arrow {
        height: calc(1.6em + 0.75rem);
    }
</style>
@endpush

@section('content')
<div class="container-fluid">
    <div class="row mb-3">
        <div class="col-12">
            <a href="{{ route('employees.index') }}" class="btn btn-secondary">&larr; Back to Employees</a>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h5 class="mb-0">Edit Employee: {{ $employee->name }}</h5>
        </div>
        <div class="card-body">
            <form action="{{ route('employees.update', $employee->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="form-group">
                    <label for="name">Employee Name <span class="text-danger">*</span></label>
                    <input type="text" name="name" id="name" class="form-control @error('name') is-invalid @enderror"
                           value="{{ old('name', $employee->name) }}" required>
                    @error('name')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="email">Email <span class="text-danger">*</span></label>
                    <input type="email" name="email" id="email" class="form-control @error('email') is-invalid @enderror"
                           value="{{ old('email', $employee->email) }}" required>
                    @error('email')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="company_id">Company <span class="text-danger">*</span></label>
                    <select name="company_id" id="company_id" class="form-control @error('company_id') is-invalid @enderror" required>
                        <option value="{{ $employee->company_id }}" selected>{{ $employee->company->name ?? 'Unknown' }}</option>
                    </select>
                    @error('company_id')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>

                <button type="submit" class="btn btn-primary">Update Employee</button>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
    $(document).ready(function() {
        $('#company_id').select2({
            placeholder: 'Search for a company...',
            allowClear: true,
            ajax: {
                url: '{{ route("api.companies.select2") }}',
                dataType: 'json',
                delay: 250,
                data: function(params) {
                    return {
                        q: params.term || '',
                        page: params.page || 1
                    };
                },
                processResults: function(data, params) {
                    params.page = params.page || 1;
                    return {
                        results: data.results,
                        pagination: data.pagination
                    };
                },
                cache: true
            },
            minimumInputLength: 0
        });

        @if(old('company_id') && old('company_id') != $employee->company_id)
        $.ajax({
            url: '{{ route("api.companies.select2") }}?q=&page=1',
            dataType: 'json',
            success: function(data) {
                var selected = data.results.find(function(item) {
                    return item.id == {{ old('company_id') }};
                });
                if (selected) {
                    $('#company_id').empty();
                    var option = new Option(selected.text, selected.id, true, true);
                    $('#company_id').append(option).trigger('change');
                }
            }
        });
        @endif
    });
</script>
@endpush
