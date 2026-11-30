<?php

namespace App\Http\Requests\Api;

use App\Models\Carrier;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreCarrierRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('create', Carrier::class) ?? false;
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $allowedModes = array_keys(config('cargotrace.carrier_service_types', [
            'RORO_SEA' => '',
            'AIR_FREIGHT' => '',
            'SEA_FREIGHT' => '',
            'ROAD_FREIGHT' => '',
            'MULTIMODAL' => '',
        ]));

        return [
            'code' => ['required', 'string', 'max:20', 'unique:carriers,code'],
            'name' => ['required', 'string', 'max:120'],
            'service_type' => ['required', 'string', Rule::in($allowedModes)],
            'contact_email' => ['nullable', 'email'],
            'contact_phone' => ['nullable', 'string', 'max:40'],
            'website' => ['nullable', 'url'],
            'is_active' => ['nullable', 'boolean'],
        ];
    }
}
