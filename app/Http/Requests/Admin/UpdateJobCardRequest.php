<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class UpdateJobCardRequest extends FormRequest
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
            'job_card_date' => ['required', 'date'],
            'customer_id' => ['required', 'exists:customers,id'],
            'vehicle_id' => ['required', 'exists:vehicles,id'],
            'service_advisor_id' => ['required', 'exists:service_advisors,id'],
            'technician_id' => ['required', 'exists:technicians,id'],
            'odometer_reading' => ['required', 'integer', 'min:0'],
            'fuel_level' => ['required', 'string', 'max:50'],
            'expected_delivery_date' => ['required', 'date', 'after_or_equal:job_card_date'],
            'complaints' => ['required', 'string'],
            'customer_instructions' => ['nullable', 'string'],
            'priority' => ['required', 'in:Low,Medium,High,Urgent'],
            'status' => ['required', 'in:Open,Assigned,Waiting For Approval,Waiting For Parts,Work In Progress,Quality Check,Completed,Delivered,Cancelled'],
            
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
            'service_advisor_id.required' => 'The service advisor selection is required.',
            'technician_id.required' => 'The technician selection is required.',
            'odometer_reading.required' => 'Odometer reading must be specified.',
            'expected_delivery_date.after_or_equal' => 'The expected delivery date must be equal or later than the job card date.',
            'labours.*.work_master_id.required_with' => 'Select a labor task service.',
            'labours.*.labour_hours.required_with' => 'Labour hours must be at least 0.01.',
            'labours.*.labour_rate.required_with' => 'Labour rate must be at least 0.01.',
            'items.*.item_id.required_with' => 'Select a material item.',
            'items.*.quantity.required_with' => 'Material quantity must be at least 0.01.',
            'items.*.rate.required_with' => 'Material rate must be at least 0.01.',
        ];
    }
}
