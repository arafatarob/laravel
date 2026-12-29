<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class CheckoutRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->hasAnyRole(['Super Admin', 'Branch Manager', 'Pharmacist', 'Cashier']) ?? false;
    }

    public function rules(): array
    {
        return [
            'shift_id' => ['required', 'integer', 'exists:shifts,id'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.medicine_id' => ['required', 'integer', 'distinct', 'exists:medicines,id'],
            'items.*.batch_id' => ['nullable', 'integer', 'exists:batches,id'],
            'items.*.quantity' => ['required', 'numeric', 'gt:0', 'max:100000'],
            'discount' => ['nullable', 'numeric', 'min:0', 'max:9999999999.99'],
            'tax' => ['nullable', 'numeric', 'min:0', 'max:9999999999.99'],
            'payment_type' => ['required', Rule::in(['Cash', 'Card', 'bKash', 'Due'])],
            'paid_amount' => ['required', 'numeric', 'min:0', 'max:9999999999.99'],
            'customer_name' => ['nullable', 'string', 'max:255'],
            'customer_phone' => ['nullable', 'string', 'max:30'],
            'prescription_image' => ['nullable', 'image', 'max:5120'],
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator) {
            if ($this->input('payment_type') === 'Due'
                && blank($this->input('customer_name'))
                && blank($this->input('customer_phone'))) {
                $validator->errors()->add('customer_name', 'A customer name or phone number is required for a due sale.');
            }

            if ((float) $this->input('discount', 0) > 0
                && ! $this->user()?->hasPermissionTo('apply discounts')) {
                $validator->errors()->add('discount', 'Discounts require manager approval.');
            }
        });
    }
}
