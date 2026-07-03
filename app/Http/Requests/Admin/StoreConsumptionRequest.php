<?php

namespace App\Http\Requests\Admin;

use App\Models\JobCard;
use Illuminate\Foundation\Http\FormRequest;

class StoreConsumptionRequest extends FormRequest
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
            'consumption_date' => ['required', 'date'],
            'job_card_id' => [
                'required',
                'exists:job_cards,id',
                function ($attribute, $value, $fail) {
                    $jobCard = JobCard::find($value);
                    if ($jobCard) {
                        // "Approved" states: Work In Progress, Quality Check, Completed, Delivered, Waiting For Parts
                        $approvedStatuses = ['Work In Progress', 'Quality Check', 'Completed', 'Delivered', 'Waiting For Parts'];
                        if (!in_array($jobCard->status, $approvedStatuses)) {
                            $fail('The selected job card is not in an approved status (current status: ' . $jobCard->status . ').');
                        }
                    }
                }
            ],
            'remarks' => ['nullable', 'string'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.item_id' => ['nullable', 'exists:items,id'],
            'items.*.is_external' => ['nullable', 'boolean'],
            'items.*.part_name' => ['required_if:items.*.is_external,1', 'nullable', 'string', 'max:255'],
            'items.*.brand' => ['nullable', 'string', 'max:255'],
            'items.*.hsn_code' => ['nullable', 'string', 'max:50'],
            'items.*.quantity' => ['required', 'numeric', 'min:0.01'],
            'items.*.purchase_rate' => ['nullable', 'numeric', 'min:0'],
            'items.*.rate' => ['nullable', 'numeric', 'min:0'],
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
            'job_card_id.required' => 'Selecting an approved Job Card is required.',
            'items.required' => 'You must add at least one spare part for consumption.',
            'items.*.item_id.required' => 'Select an item to consume.',
            'items.*.quantity.required' => 'Specify a valid quantity.',
        ];
    }
}
