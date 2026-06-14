<?php

namespace App\Exports;

use App\Company;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class AllCompaniesExport implements FromCollection, WithHeadings, WithMapping
{
    protected $dateFrom;
    protected $dateTo;

    public function __construct($dateFrom = null, $dateTo = null)
    {
        $this->dateFrom = $dateFrom;
        $this->dateTo   = $dateTo;
    }

    public function collection()
    {
        $query = Company::withCount('employees');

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
        return ['No', 'Name', 'Email', 'Website', 'Total Employees', 'Created At'];
    }

    public function map($company): array
    {
        static $no = 0;
        $no++;
        return [
            $no,
            $company->name,
            $company->email,
            $company->website,
            $company->employees_count,
            $company->created_at->format('d/m/Y'),
        ];
    }
}
