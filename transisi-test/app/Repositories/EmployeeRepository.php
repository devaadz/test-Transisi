<?php

namespace App\Repositories;

use App\Employee;

class EmployeeRepository
{
    public function getAll()
    {
        return Employee::with('company')->paginate(5);
    }

    public function findById($id)
    {
        return Employee::with('company')->findOrFail($id);
    }

    public function create(array $data)
    {
        return Employee::create($data);
    }

    public function update($id, array $data)
    {
        $employee = $this->findById($id);
        $employee->update($data);

        return $employee;
    }

    public function delete($id)
    {
        $employee = $this->findById($id);

        return $employee->delete();
    }

    public function getByCompany($companyId)
    {
        return Employee::where('company_id', $companyId)->get();
    }

    public function getLatest()
    {
        return Employee::with('company')->latest()->take(5)->get();
    }

    public function count()
    {
        return Employee::count();
    }
}
