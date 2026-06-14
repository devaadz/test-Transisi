<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Employees - {{ $company->name }}</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 12px; }
        h1 { font-size: 18px; margin-bottom: 5px; }
        h2 { font-size: 14px; margin-bottom: 5px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #333; padding: 6px 8px; text-align: left; }
        th { background: #f0f0f0; }
        .company-info { margin-bottom: 15px; }
        .company-info p { margin: 3px 0; }
    </style>
</head>
<body>
    <h1>Company Information</h1>
    <div class="company-info">
        <p><strong>Name:</strong> {{ $company->name }}</p>
        <p><strong>Email:</strong> {{ $company->email }}</p>
        <p><strong>Website:</strong> {{ $company->website }}</p>
    </div>

    <h2>Employee List</h2>
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Name</th>
                <th>Email</th>
            </tr>
        </thead>
        <tbody>
            @forelse($employees as $index => $employee)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $employee->name }}</td>
                    <td>{{ $employee->email }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="3">No employees found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
