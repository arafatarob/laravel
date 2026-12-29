<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ShiftRegisterRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->hasAnyRole(['Super Admin', 'Branch Manager', 'Pharmacist', 'Cashier']) ?? false;
    }

    public function rules(): array
    {
        return match (true) {
            $this->routeIs('pos.shifts.open') => [
                'opening_cash' => ['required', 'numeric', 'min:0', 'max:9999999999.99'],
            ],
            $this->routeIs('pos.shifts.cash') => [
                'type' => ['required', 'in:cash_in,cash_out'],
                'amount' => ['required', 'numeric', 'gt:0', 'max:9999999999.99'],
                'reason' => ['required', 'string', 'max:255'],
            ],
            default => [
                'closing_cash' => ['required', 'numeric', 'min:0', 'max:9999999999.99'],
            ],
        };
    }
}
