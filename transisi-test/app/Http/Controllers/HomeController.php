<?php

namespace App\Http\Controllers;

use App\Exports\AllCompaniesExport;
use App\Exports\AllEmployeesExport;
use App\Repositories\CompanyRepository;
use App\Repositories\EmployeeRepository;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class HomeController extends Controller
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
        $totalCompanies  = $this->companyRepository->count();
        $totalEmployees  = $this->employeeRepository->count();
        $latestCompanies = $this->companyRepository->getLatest();
        $latestEmployees = $this->employeeRepository->getLatest();
        $allCompanies    = $this->companyRepository->getAllCompanies();

        return view('dashboard.index', compact(
            'totalCompanies',
            'totalEmployees',
            'latestCompanies',
            'latestEmployees',
            'allCompanies'
        ));
    }

    public function exportEmployeesExcel(Request $request)
    {
        $companyId = $request->get('company_id');
        $dateFrom  = $request->get('date_from');
        $dateTo    = $request->get('date_to');

        return Excel::download(
            new AllEmployeesExport($companyId, $dateFrom, $dateTo),
            'employees.xlsx'
        );
    }

    public function exportCompaniesExcel(Request $request)
    {
        $dateFrom = $request->get('date_from');
        $dateTo   = $request->get('date_to');

        return Excel::download(
            new AllCompaniesExport($dateFrom, $dateTo),
            'companies.xlsx'
        );
    }
}
