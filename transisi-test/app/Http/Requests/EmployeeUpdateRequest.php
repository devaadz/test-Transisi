<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class EmployeeUpdateRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'name'       => 'required|string|max:255',
            'email'      => 'required|email|max:255',
            'company_id' => 'required|integer|exists:companies,id',
        ];
    }

    public function messages()
    {
        return [
            'name.required'       => 'Employee name is required.',
            'email.required'      => 'Employee email is required.',
            'email.email'         => 'Please enter a valid email address.',
            'company_id.required' => 'Please select a company.',
            'company_id.exists'   => 'Selected company does not exist.',
        ];
    }
}
