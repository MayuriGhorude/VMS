<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class UpdateServiceAdvisorRequest extends FormRequest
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
        $advisorId = is_object($this->route('service_advisor')) ? $this->route('service_advisor')->id : $this->route('service_advisor');

        return [
            'employee_code' => ['required', 'string', 'max:50', 'unique:service_advisors,employee_code,' . $advisorId],
            'advisor_name' => ['required', 'string', 'max:255'],
            'mobile_no' => ['required', 'numeric', 'digits:10'],
            'alternate_mobile_no' => ['nullable', 'numeric', 'digits:10'],
            'email' => ['nullable', 'email', 'max:150'],
            'address' => ['required', 'string', 'max:500'],
            'city' => ['required', 'string', 'max:100'],
            'joining_date' => ['required', 'date'],
            'experience_years' => ['required', 'numeric', 'min:0', 'max:60'],
            'designation' => ['required', 'string', 'max:100'],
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
            'advisor_name.required' => 'The advisor name is required.',
            'mobile_no.required' => 'The mobile number is required.',
            'mobile_no.digits' => 'The mobile number must be exactly 10 digits.',
            'alternate_mobile_no.digits' => 'The alternate mobile number must be exactly 10 digits.',
            'joining_date.required' => 'The joining date is required.',
            'designation.required' => 'The designation is required.',
        ];
    }
}
