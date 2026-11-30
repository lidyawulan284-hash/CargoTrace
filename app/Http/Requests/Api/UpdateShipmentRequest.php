<?php

namespace App\Http\Requests\Api;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateShipmentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->canManageShipments() ?? false;
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'carrier_id' => ['sometimes', 'exists:carriers,id'],
            'cargo_type' => ['sometimes', 'string', 'max:60'],
            'total_weight_kg' => ['sometimes', 'numeric', 'min:0'],
            'total_volume_cbm' => ['sometimes', 'numeric', 'min:0'],
            'expected_departure' => ['sometimes', 'date'],
            'expected_arrival' => ['sometimes', 'date'],
            'estimated_arrival' => ['sometimes', 'nullable', 'date'],
            'notes' => ['nullable', 'string'],
        ];
    }
}
