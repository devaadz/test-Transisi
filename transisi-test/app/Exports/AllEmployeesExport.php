<?php

namespace App\Exports;

use App\Employee;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class AllEmployeesExport implements FromCollection, WithHeadings, WithMapping
{
    protected $companyId;
    protected $dateFrom;
    protected $dateTo;

    public function __construct($companyId = null, $dateFrom = null, $dateTo = null)
    {
        $this->companyId = $companyId;
        $this->dateFrom  = $dateFrom;
        $this->dateTo    = $dateTo;
    }

    public function collection()
    {
        $query = Employee::with('company');

        if ($this->companyId) {
            $query->where('company_id', $this->companyId);
        }

        if ($this->dateFrom) {
            $query->whereDate('created_at', '>=', $this->dateFrom);
        }

        if ($this->dateTo) {
            $query->whereDate('created_at', '<=', $this->dateTo);
        }

        return $query->get();
    }

    public function headings(): array
    {
        return ['No', 'Name', 'Email', 'Company', 'Created At'];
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
            $employee->created_at->format('d/m/Y'),
        ];
    }
}
