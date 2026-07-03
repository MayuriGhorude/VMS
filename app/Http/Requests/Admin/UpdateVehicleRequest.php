<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class UpdateVehicleRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return auth()->check() && auth()->user()->isAdmin();
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $vehicleId = $this->route('vehicle') instanceof \App\Models\Vehicle ? $this->route('vehicle')->id : $this->route('vehicle');

        return [
            'customer_id' => ['required', 'exists:customers,id'],
            'car_company_id' => ['required', 'exists:car_companies,id'],
            'car_model_id' => ['required', 'exists:car_models,id'],
            'car_sub_model_id' => ['required', 'exists:car_sub_models,id'],
            'registration_no' => ['required', 'string', 'max:50', 'unique:vehicles,registration_no,' . $vehicleId],
            'engine_no' => ['required', 'string', 'max:100'],
            'chassis_no' => ['required', 'string', 'max:100'],
            'vehicle_color' => ['required', 'string', 'max:50'],
            'manufacturing_year' => ['required', 'integer', 'min:1900', 'max:' . (date('Y') + 1)],
            'fuel_type' => ['required', 'string', 'max:50'],
            'transmission' => ['required', 'string', 'max:50'],
            'insurance_company' => ['nullable', 'string', 'max:255'],
            'insurance_policy_no' => ['nullable', 'string', 'max:100'],
            'insurance_expiry_date' => ['nullable', 'date'],
            'rc_number' => ['required', 'string', 'max:100'],
            'registration_date' => ['required', 'date'],
            'status' => ['required', 'in:Active,Inactive'],
        ];
    }
}
