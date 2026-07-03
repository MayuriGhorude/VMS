<?php

namespace App\Http\Requests\Admin;

use App\Models\Item;
use Illuminate\Foundation\Http\FormRequest;

class StoreStockAdjustmentRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return auth()->check() && auth()->user()->isAdmin();
    }

    public function rules(): array
    {
        return [
            'item_id' => ['required', 'exists:items,id'],
            'adjustment_type' => ['required', 'in:Increase,Decrease'],
            'quantity' => [
                'required', 
                'numeric', 
                'min:0.01',
                function ($attribute, $value, $fail) {
                    if ($this->input('adjustment_type') === 'Decrease') {
                        $item = Item::find($this->input('item_id'));
                        if ($item && $item->current_stock < $value) {
                            $fail('The deduction quantity exceeds the current stock of ' . $item->current_stock . ' units.');
                        }
                    }
                }
            ],
            'rate' => ['required_if:adjustment_type,Increase', 'nullable', 'numeric', 'min:0.00'],
            'reason' => ['required', 'in:Damage,Lost,Physical Count,Expired,Other'],
            'remarks' => ['nullable', 'string', 'max:500'],
            'adjustment_date' => ['required', 'date'],
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'item_id.required' => 'Select an item to adjust.',
            'rate.required_if' => 'Stock rate is required for increase adjustments.',
            'reason.required' => 'Select a reason code for adjustment.',
            'reason.in' => 'Selected reason code is invalid.',
        ];
    }
}
