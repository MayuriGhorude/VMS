<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class UpdateWorkMasterRequest extends FormRequest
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
        $workMasterId = is_object($this->route('work_master')) ? $this->route('work_master')->id : $this->route('work_master');

        return [
            'work_code' => ['required', 'string', 'max:50', 'unique:work_masters,work_code,' . $workMasterId],
            'work_name' => ['required', 'string', 'max:255'],
            'work_category' => ['required', 'string', 'max:100'],
            'labour_charge' => ['required', 'numeric', 'min:0'],
            'labour_hours' => ['nullable', 'numeric'],
            'labour_rate' => ['nullable', 'numeric'],
            'gst_percentage' => ['required', 'numeric', 'min:0', 'max:100'],
            'status' => ['required', 'in:Active,Inactive'],
            'description' => ['nullable', 'string', 'max:1000'],
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'work_code.required' => 'The work code is required.',
            'work_code.unique' => 'This work code has already been registered.',
            'work_name.required' => 'The work name is required.',
            'labour_hours.required' => 'Labour hours are required.',
            'labour_hours.min' => 'Labour hours must be greater than zero.',
            'labour_rate.required' => 'Labour rate is required.',
            'labour_rate.min' => 'Labour rate must be greater than zero.',
        ];
    }
}
