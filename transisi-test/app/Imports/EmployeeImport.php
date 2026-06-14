<?php

namespace App\Imports;

use App\Company;
use App\Employee;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithBatchInserts;
use Maatwebsite\Excel\Concerns\WithChunkReading;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;

class EmployeeImport implements ToModel, WithChunkReading, WithBatchInserts, WithHeadingRow, WithValidation
{
    protected $rowCount = 0;
    protected $companyCache = [];

    public function model(array $row)
    {
        $this->rowCount++;

        $companyName = trim($row['company']);

        if (isset($this->companyCache[$companyName])) {
            $companyId = $this->companyCache[$companyName];
        } else {
            $company = Company::firstOrCreate(
                ['name' => $companyName],
                [
                    'email'   => strtolower(str_replace(' ', '', $companyName)) . '@example.com',
                    'website' => 'https://' . strtolower(str_replace(' ', '', $companyName)) . '.com',
                    'logo'    => '',
                ]
            );
            $companyId = $company->id;
            $this->companyCache[$companyName] = $companyId;
        }

        return new Employee([
            'company_id' => $companyId,
            'name'       => $row['name'],
            'email'      => $row['email'],
        ]);
    }

    public function batchSize(): int
    {
        return 10;
    }

    public function chunkSize(): int
    {
        return 10;
    }

    public function rules(): array
    {
        return [
            'name'    => 'required|string|max:255',
            'email'   => 'required|email|max:255',
            'company' => 'required|string|max:255',
        ];
    }

    public function getRowCount(): int
    {
        return $this->rowCount;
    }
}
