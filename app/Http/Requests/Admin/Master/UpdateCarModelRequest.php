<?php

namespace App\Http\Requests\Admin\Master;

use Illuminate\Foundation\Http\FormRequest;

class UpdateCarModelRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check() && auth()->user()->isAdmin();
    }

    public function rules(): array
    {
        return [
            'car_company_id' => ['required', 'exists:car_companies,id'],
            'model_name' => ['required', 'string', 'max:255'],
            'status' => ['required', 'in:Active,Inactive'],
        ];
    }
}
