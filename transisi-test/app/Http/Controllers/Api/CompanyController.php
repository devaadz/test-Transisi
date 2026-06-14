<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Repositories\CompanyRepository;
use Illuminate\Http\Request;

class CompanyController extends Controller
{
    protected $companyRepository;

    public function __construct(CompanyRepository $companyRepository)
    {
        $this->companyRepository = $companyRepository;
    }

    public function select2(Request $request)
    {
        $search = $request->get('q', '');
        $page   = $request->get('page', 1);

        return response()->json(
            $this->companyRepository->select2($search, $page)
        );
    }
}
