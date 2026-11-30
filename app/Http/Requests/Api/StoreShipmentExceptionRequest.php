<?php

namespace App\Http\Requests\Api;

use App\Models\ShipmentException;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreShipmentExceptionRequest extends FormRequest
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
            'exception_type' => ['required', 'string', Rule::in(ShipmentException::TYPES)],
            'severity' => ['required', 'string', Rule::in([
                ShipmentException::SEVERITY_LOW,
                ShipmentException::SEVERITY_MEDIUM,
                ShipmentException::SEVERITY_HIGH,
                ShipmentException::SEVERITY_CRITICAL,
            ])],
            'description' => ['required', 'string'],
            'delay_impact_hours' => ['nullable', 'integer', 'min:0'],
            'tracking_event_id' => ['nullable', 'exists:tracking_events,id'],
            'detected_at' => ['nullable', 'date'],
        ];
    }
}
