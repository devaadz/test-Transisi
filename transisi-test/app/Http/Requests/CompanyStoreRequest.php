<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CompanyStoreRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'name'    => 'required|string|max:255',
            'email'   => 'required|email|max:255',
            'website' => 'required|url|max:255',
            'logo'    => 'required|image|mimes:png|max:2048|dimensions:min_width=100,min_height=100',
        ];
    }

    public function messages()
    {
        return [
            'logo.required'      => 'Company logo is required.',
            'logo.image'         => 'Logo must be an image file.',
            'logo.mimes'         => 'Logo must be a PNG file.',
            'logo.max'           => 'Logo size must not exceed 2MB.',
            'logo.dimensions'    => 'Logo must be at least 100x100 pixels.',
        ];
    }
}
