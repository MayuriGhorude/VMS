<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class UpdateCustomerRequest extends FormRequest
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
        $customerId = $this->route('customer') instanceof \App\Models\Customer ? $this->route('customer')->id : $this->route('customer');

        return [
            'customer_type' => ['required', 'in:Individual,Corporate'],
            'customer_name' => ['required', 'string', 'max:255'],
            'company_name' => ['nullable', 'required_if:customer_type,Corporate', 'string', 'max:255'],
            'mobile_no' => ['required', 'string', 'max:50', 'unique:customers,mobile_no,' . $customerId],
            'alternate_mobile_no' => ['nullable', 'string', 'max:50'],
            'email' => ['nullable', 'email', 'max:255'],
            'address' => ['required', 'string', 'max:500'],
            'city' => ['required', 'string', 'max:100'],
            'state' => ['required', 'string', 'max:100'],
            'pincode' => ['required', 'string', 'max:20'],
            'gst_no' => ['nullable', 'string', 'max:50'],
            'status' => ['required', 'in:Active,Inactive'],
        ];
    }
}
