<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class UpdateQuotationRequest extends FormRequest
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
            'quotation_date' => ['required', 'date'],
            'valid_until' => ['required', 'date', 'after_or_equal:quotation_date'],
            'job_card_id' => ['nullable', 'exists:job_cards,id'],
            'customer_id' => ['required', 'exists:customers,id'],
            'vehicle_id' => ['required', 'exists:vehicles,id'],
            'complaints' => ['required', 'string'],
            'status' => ['required', 'in:Draft,Pending Approval,Approved,Rejected,Converted to Invoice'],
            
            // Nested arrays
            'labours' => ['nullable', 'array'],
            'labours.*.work_master_id' => ['required_with:labours', 'exists:work_masters,id'],
            'labours.*.labour_charge' => ['required_with:labours', 'numeric', 'min:0.00'],
            'labours.*.labour_hours' => ['nullable', 'numeric'],
            'labours.*.labour_rate' => ['nullable', 'numeric'],
            'labours.*.discount' => ['nullable', 'numeric', 'min:0'],
            'labours.*.gst_percentage' => ['nullable', 'numeric', 'min:0', 'max:100'],
            
            'items' => ['nullable', 'array'],
            'items.*.item_id' => ['nullable', 'exists:items,id'],
            'items.*.is_external' => ['nullable', 'boolean'],
            'items.*.part_name' => ['required_if:items.*.is_external,1', 'nullable', 'string', 'max:255'],
            'items.*.brand' => ['nullable', 'string', 'max:255'],
            'items.*.hsn_code' => ['nullable', 'string', 'max:50'],
            'items.*.quantity' => ['required_with:items', 'numeric', 'min:0.01'],
            'items.*.purchase_rate' => ['nullable', 'numeric', 'min:0'],
            'items.*.rate' => ['required_with:items', 'numeric', 'min:0'],
            'items.*.gst_percentage' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'items.*.vendor_name' => ['nullable', 'string', 'max:255'],
            'items.*.remarks' => ['nullable', 'string', 'max:1000'],
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'customer_id.required' => 'The customer field is required.',
            'vehicle_id.required' => 'The vehicle registration is required.',
            'valid_until.after_or_equal' => 'The validity date must be equal or later than the quotation date.',
            'labours.*.work_master_id.required_with' => 'Select a labor task service.',
            'labours.*.labour_hours.required_with' => 'Labour hours must be at least 0.01.',
            'labours.*.labour_rate.required_with' => 'Labour rate must be at least 0.01.',
            'items.*.item_id.required_with' => 'Select a material item.',
            'items.*.quantity.required_with' => 'Material quantity must be at least 0.01.',
            'items.*.rate.required_with' => 'Material rate must be at least 0.01.',
        ];
    }
}
