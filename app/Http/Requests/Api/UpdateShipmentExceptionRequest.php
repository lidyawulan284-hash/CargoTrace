<?php

namespace App\Http\Requests\Api;

use App\Models\ShipmentException;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateShipmentExceptionRequest extends FormRequest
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
        $targetStatus = $this->input('status', ShipmentException::STATUS_RESOLVED);
        $isResolving = $targetStatus === ShipmentException::STATUS_RESOLVED;

        return [
            'status' => ['sometimes', 'string', Rule::in([
                ShipmentException::STATUS_INVESTIGATING,
                ShipmentException::STATUS_RESOLVED,
            ])],
            'resolution_notes' => $isResolving
                ? ['required', 'string', 'min:5']
                : ['nullable', 'string'],
        ];
    }
}
