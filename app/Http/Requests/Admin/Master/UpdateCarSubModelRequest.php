<?php

namespace App\Http\Requests\Admin\Master;

use Illuminate\Foundation\Http\FormRequest;

class UpdateCarSubModelRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check() && auth()->user()->isAdmin();
    }

    public function rules(): array
    {
        return [
            'car_model_id' => ['required', 'exists:car_models,id'],
            'sub_model_name' => ['required', 'string', 'max:255'],
            'fuel_type' => ['required', 'string', 'in:Petrol,Diesel,EV,CNG,Hybrid'],
            'transmission' => ['required', 'string', 'in:Manual,Automatic'],
            'variant' => ['nullable', 'string', 'max:255'],
            'status' => ['required', 'in:Active,Inactive'],
        ];
    }
}
