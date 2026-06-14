<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;

Route::get('/', function () {
    return redirect()->route('login');
});

Auth::routes();

Route::get('/home', 'HomeController@index')->name('home');
Route::get('/dashboard', 'HomeController@index')->name('dashboard');

Route::get('company-logo/{path}', function ($path) {
    $fullPath = storage_path('app/' . $path);
    if (!file_exists($fullPath)) {
        abort(404);
    }
    return response()->file($fullPath);
})->where('path', '.*')->name('company.logo');

Route::middleware('auth')->group(function () {
    Route::get('export-employees', 'HomeController@exportEmployeesExcel')->name('export.employees');
    Route::get('export-companies', 'HomeController@exportCompaniesExcel')->name('export.companies');

    Route::resource('companies', 'CompanyController');
    Route::get('companies/{id}/export-pdf', 'CompanyController@exportPdf')->name('companies.export-pdf');
    Route::get('companies/{id}/export-excel', 'CompanyController@exportExcel')->name('companies.export-excel');

    Route::get('employees/import', 'ImportController@index')->name('employees.import.index');
    Route::post('employees/import', 'ImportController@store')->name('employees.import.store');

    Route::resource('employees', 'EmployeeController');

    Route::get('api/companies/select2', 'Api\CompanyController@select2')->name('api.companies.select2');
});
