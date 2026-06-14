<?php

namespace App\Exports;

use App\Employee;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class EmployeeExport implements FromCollection, WithHeadings, WithMapping
{
    protected $companyId;

    public function __construct($companyId)
    {
        $this->companyId = $companyId;
    }

    public function collection()
    {
        return Employee::where('company_id', $this->companyId)
                       ->with('company')
                       ->get();
    }

    public function headings(): array
    {
        return [
            'No',
            'Name',
            'Email',
            'Company',
        ];
    }

    public function map($employee): array
    {
        static $no = 0;
        $no++;

        return [
            $no,
            $employee->name,
            $employee->email,
            $employee->company->name ?? '-',
        ];
    }
}
