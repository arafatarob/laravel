<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreBatchRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->hasAnyRole(['Super Admin', 'Branch Manager']) ?? false;
    }

    public function rules(): array
    {
        return [
            'medicine_id' => ['required', 'integer', Rule::exists('medicines', 'id')->where('is_active', true)->whereNull('deleted_at')],
            'branch_id' => [$this->user()?->hasRole('Super Admin') ? 'required' : 'nullable', 'integer', Rule::exists('branches', 'id')->where('is_active', true)->whereNull('deleted_at')],
            'supplier_id' => ['nullable', 'integer', Rule::exists('suppliers', 'id')->where('is_active', true)->whereNull('deleted_at')],
            'batch_no' => ['required', 'string', 'max:100'],
            'purchase_rate' => ['required', 'numeric', 'min:0', 'max:99999999.9999'],
            'mrp' => ['required', 'numeric', 'gt:0', 'max:99999999.9999'],
            'expiry_date' => ['required', 'date', 'after:today'],
            'stock_qty' => ['required', 'numeric', 'gt:0', 'max:999999999.999'],
            'alert_days' => ['required', 'integer', 'min:1', 'max:365'],
        ];
    }
}
