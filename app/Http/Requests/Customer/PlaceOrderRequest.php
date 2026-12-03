<?php

namespace App\Http\Requests\Customer;

use Illuminate\Foundation\Http\FormRequest;

class PlaceOrderRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:32'],
            'pickup_slot_id' => ['required', 'integer', 'exists:pickup_slots,id'],
            'notes' => ['nullable', 'string', 'max:1000'],
            'consent' => ['accepted'],
            'token' => ['required', 'string'],
            'payment_method' => ['nullable', 'in:pickup,card'],
            'src' => ['nullable', 'string', 'max:64'],
            'discount_code' => ['nullable', 'string', 'max:32'],
        ];
    }

    public function validatedData(): array
    {
        return $this->validated();
    }
}
