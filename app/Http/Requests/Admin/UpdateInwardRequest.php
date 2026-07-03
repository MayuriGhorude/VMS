<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class UpdateInwardRequest extends FormRequest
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
        return [
            // Header Validation
            'vendor_id' => ['required', 'exists:vendors,id'],
            'inward_purpose' => ['required', 'in:Stock,Specific'],
            'vehicle_id' => ['nullable', 'required_if:inward_purpose,Specific', 'exists:vehicles,id'],
            'bill_no' => ['required', 'string', 'max:100'],
            'bill_date' => ['required', 'date'],
            'inward_date' => ['required', 'date'],
            'remarks' => ['nullable', 'string', 'max:1000'],
            'status' => ['required', 'in:Active,Inactive'],

            // Line Items Validation
            'items' => ['required', 'array', 'min:1'],
            'items.*.item_id' => ['required', 'exists:items,id'],
            'items.*.quantity' => ['required', 'integer', 'min:1'],
            'items.*.purchase_rate' => ['required', 'numeric', 'min:0.01'],
            'items.*.mrp' => [
                'required',
                'numeric',
                'min:0.01',
                function ($attribute, $value, $fail) {
                    preg_match('/items\.(\d+)\.mrp/', $attribute, $matches);
                    if (isset($matches[1])) {
                        $index = $matches[1];
                        $purchaseRate = $this->input("items.{$index}.purchase_rate");
                        if ($value < $purchaseRate) {
                            $fail("The MRP must be greater than or equal to the Purchase Rate.");
                        }
                    }
                }
            ],
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'vehicle_id.required_if' => 'The vehicle field is required when the inward purpose is Specific.',
            'items.required' => 'At least one inward item line is required.',
            'items.min' => 'At least one inward item line is required.',
            'items.*.item_id.required' => 'The item selection is required.',
            'items.*.quantity.required' => 'The item quantity is required.',
            'items.*.quantity.min' => 'The item quantity must be at least 1.',
            'items.*.purchase_rate.required' => 'The purchase rate is required.',
            'items.*.purchase_rate.min' => 'The purchase rate must be positive.',
        ];
    }
}
