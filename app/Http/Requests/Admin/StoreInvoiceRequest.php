<?php

namespace App\Http\Requests\Admin;

use App\Models\Invoice;
use Illuminate\Foundation\Http\FormRequest;

class StoreInvoiceRequest extends FormRequest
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
            'invoice_date' => ['required', 'date'],
            'job_card_id' => [
                'required',
                'exists:job_cards,id',
                function ($attribute, $value, $fail) {
                    // Check if invoice already exists for this Job Card
                    $exists = Invoice::where('job_card_id', $value)->exists();
                    if ($exists) {
                        $fail('An invoice has already been generated for this Job Card.');
                    }
                }
            ],
            'payment_mode' => ['required', 'in:Cash,Card,UPI,Net Banking,Cheque'],
            'payment_status' => ['required', 'in:Paid,Unpaid,Partially Paid'],
            'tax_type' => ['required', 'in:Intrastate,Interstate'],
            
            // Item rows
            'items' => ['required', 'array', 'min:1'],
            'items.*.type' => ['required', 'in:Labour,Part,External Part'],
            'items.*.reference_id' => ['nullable', 'integer'],
            'items.*.is_external' => ['nullable', 'boolean'],
            'items.*.description' => ['required', 'string'],
            'items.*.hsn_sac' => ['required', 'string'],
            'items.*.quantity' => ['required', 'numeric', 'min:0.01'],
            'items.*.rate' => ['required', 'numeric', 'min:0.00'],
            'items.*.discount' => ['nullable', 'numeric', 'min:0'],
            'items.*.gst_percentage' => ['required', 'numeric', 'min:0', 'max:100'],
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'job_card_id.required' => 'Selecting a Job Card is required.',
            'items.required' => 'The invoice must contain at least one billing item.',
            'items.*.description.required' => 'Line description is required.',
            'items.*.hsn_sac.required' => 'HSN/SAC code is required.',
            'items.*.quantity.required' => 'Line quantity is required.',
            'items.*.rate.required' => 'Line rate is required.',
            'items.*.gst_percentage.required' => 'GST percentage is required.',
        ];
    }
}
