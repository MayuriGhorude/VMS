<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class UpdateTechnicianRequest extends FormRequest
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
        $technicianId = is_object($this->route('technician')) ? $this->route('technician')->id : $this->route('technician');

        return [
            'employee_code' => ['required', 'string', 'max:50', 'unique:technicians,employee_code,' . $technicianId],
            'employee_name' => ['required', 'string', 'max:255'],
            'mobile_no' => ['required', 'numeric', 'digits:10'],
            'email' => ['nullable', 'email', 'max:150'],
            'address' => ['required', 'string', 'max:500'],
            'city' => ['required', 'string', 'max:100'],
            'joining_date' => ['required', 'date'],
            'experience_years' => ['required', 'numeric', 'min:0', 'max:60'],
            'specialization' => ['required', 'string', 'max:100'],
            'status' => ['required', 'in:Active,Inactive'],
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'employee_code.required' => 'The employee code is required.',
            'employee_code.unique' => 'This employee code has already been registered.',
            'employee_name.required' => 'The employee name is required.',
            'mobile_no.required' => 'The mobile number is required.',
            'mobile_no.digits' => 'The mobile number must be exactly 10 digits.',
            'joining_date.required' => 'The joining date is required.',
            'specialization.required' => 'The specialization is required.',
        ];
    }
}
