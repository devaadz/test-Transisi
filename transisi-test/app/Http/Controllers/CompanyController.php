<?php

namespace App\Http\Controllers;

use App\Exports\EmployeeExport;
use App\Http\Requests\CompanyStoreRequest;
use App\Http\Requests\CompanyUpdateRequest;
use App\Repositories\CompanyRepository;
use App\Repositories\EmployeeRepository;
use Barryvdh\Snappy\Facades\SnappyPdf;
use Maatwebsite\Excel\Facades\Excel;

class CompanyController extends Controller
{
    protected $companyRepository;
    protected $employeeRepository;

    public function __construct(CompanyRepository $companyRepository, EmployeeRepository $employeeRepository)
    {
        $this->middleware('auth');
        $this->companyRepository  = $companyRepository;
        $this->employeeRepository = $employeeRepository;
    }

    public function index()
    {
        $companies = $this->companyRepository->getAll();
        return view('companies.index', compact('companies'));
    }

    public function create()
    {
        return view('companies.create');
    }

    public function store(CompanyStoreRequest $request)
    {
        $this->companyRepository->create($request->validated());

        return redirect()->route('companies.index')
                         ->with('success', 'Company created successfully.');
    }

    public function show($id)
    {
        $company  = $this->companyRepository->findById($id);
        $employees = $this->employeeRepository->getByCompany($id);
        return view('companies.show', compact('company', 'employees'));
    }

    public function edit($id)
    {
        $company = $this->companyRepository->findById($id);
        return view('companies.edit', compact('company'));
    }

    public function update(CompanyUpdateRequest $request, $id)
    {
        $this->companyRepository->update($id, $request->validated());

        return redirect()->route('companies.index')
                         ->with('success', 'Company updated successfully.');
    }

    public function destroy($id)
    {
        $this->companyRepository->delete($id);

        return redirect()->route('companies.index')
                         ->with('success', 'Company deleted successfully.');
    }

    public function exportPdf($id)
    {
        $company  = $this->companyRepository->findById($id);
        $employees = $this->employeeRepository->getByCompany($id);

        $pdf = SnappyPdf::loadView('companies.pdf', compact('company', 'employees'));

        return $pdf->download("employees-company-{$id}.pdf");
    }

    public function exportExcel($id)
    {
        $company = $this->companyRepository->findById($id);

        return Excel::download(
            new EmployeeExport($id),
            "employees-company-{$id}.xlsx"
        );
    }
}
