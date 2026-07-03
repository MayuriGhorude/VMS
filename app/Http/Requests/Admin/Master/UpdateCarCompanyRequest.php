<?php

namespace App\Http\Requests\Admin\Master;

use Illuminate\Foundation\Http\FormRequest;

class UpdateCarCompanyRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check() && auth()->user()->isAdmin();
    }

    public function rules(): array
    {
        $companyId = $this->route('car_company') instanceof \App\Models\CarCompany ? $this->route('car_company')->id : $this->route('car_company');

        return [
            'company_name' => ['required', 'string', 'max:255', 'unique:car_companies,company_name,' . $companyId],
            'status' => ['required', 'in:Active,Inactive'],
        ];
    }
}
