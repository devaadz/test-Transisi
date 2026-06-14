<?php

namespace App\Http\Controllers;

use App\Http\Requests\EmployeeStoreRequest;
use App\Http\Requests\EmployeeUpdateRequest;
// use App\Company;
use App\Repositories\EmployeeRepository;
use App\Repositories\CompanyRepository;

class EmployeeController extends Controller
{
    protected $employeeRepository;
    protected $companyRepository;

    public function __construct(EmployeeRepository $employeeRepository, CompanyRepository $companyRepository)
    {
        $this->middleware('auth');
        $this->employeeRepository = $employeeRepository;
        $this->companyRepository = $companyRepository;
    }

    public function index()
    {
        $employees   = $this->employeeRepository->getAll();
        $allCompanies = $this->companyRepository->getAllCompanies();
        return view('employees.index', compact('employees', 'allCompanies'));
    }

    public function create()
    {
        return view('employees.create');
    }

    public function store(EmployeeStoreRequest $request)
    {
        $this->employeeRepository->create($request->validated());

        return redirect()->route('employees.index')
            ->with('success', 'Employee created successfully.');
    }

    public function show($id)
    {
        $employee = $this->employeeRepository->findById($id);
        return view('employees.show', compact('employee'));
    }

    public function edit($id)
    {
        $employee = $this->employeeRepository->findById($id);
        return view('employees.edit', compact('employee'));
    }

    public function update(EmployeeUpdateRequest $request, $id)
    {
        $this->employeeRepository->update($id, $request->validated());

        return redirect()->route('employees.index')
            ->with('success', 'Employee updated successfully.');
    }

    public function destroy($id)
    {
        $this->employeeRepository->delete($id);

        return redirect()->route('employees.index')
            ->with('success', 'Employee deleted successfully.');
    }
}
