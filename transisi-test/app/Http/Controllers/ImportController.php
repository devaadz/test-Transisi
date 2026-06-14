<?php

namespace App\Http\Controllers;

use App\Imports\EmployeeImport;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class ImportController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        return view('employees.import');
    }

    public function store(Request $request)
    {
        $request->validate([
            'file' => 'required|file|mimes:xlsx,xls,csv',
        ]);

        $import  = new EmployeeImport();
        $imported = Excel::import($import, $request->file('file'));

        $count = $import->getRowCount();

        return redirect()->route('employees.import.index')
                         ->with('success', "Import completed. {$count} employees imported successfully.");
    }
}
