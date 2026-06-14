<?php

namespace App\Repositories;

use App\Company;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class CompanyRepository
{
    public function getAll()
    {
        return Company::paginate(5);
    }
    public function getAllCompanies()
    {
        return Company::all();
    }

    public function findById($id)
    {
        return Company::findOrFail($id);
    }

    public function create(array $data)
    {
        if (isset($data['logo']) && $data['logo'] instanceof UploadedFile) {
            $data['logo'] = $data['logo']->store('company', 'local');
        }

        return Company::create($data);
    }

    public function update($id, array $data)
    {
        $company = $this->findById($id);

        if (isset($data['logo']) && $data['logo'] instanceof UploadedFile) {
            if ($company->logo) {
                Storage::disk('local')->delete($company->logo);
            }
            $data['logo'] = $data['logo']->store('company', 'local');
        }

        $company->update($data);

        return $company;
    }

    public function delete($id)
    {
        $company = $this->findById($id);

        if ($company->logo) {
            Storage::disk('local')->delete($company->logo);
        }

        return $company->delete();
    }

    public function getLatest()
    {
        return Company::latest()->take(5)->get();
    }

    public function count()
    {
        return Company::count();
    }

    public function select2($search, $page)
    {
        $query = Company::query();

        if ($search) {
            $query->where('name', 'like', "%{$search}%");
        }

        $perPage = 10;
        $results = $query->select('id', 'name as text')
            ->paginate($perPage, ['*'], 'page', $page);

        return [
            'results'    => $results->items(),
            'pagination' => [
                'more' => $results->hasMorePages(),
            ],
        ];
    }
}
