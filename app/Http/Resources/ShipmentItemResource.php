<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ShipmentItemResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'shipment_id' => $this->shipment_id,
            'item_description' => $this->item_description,
            'vehicle_model' => $this->vehicle_model,
            'vin_number' => $this->vin_number,
            'cargo_category' => $this->cargo_category,
            'quantity' => (int) $this->quantity,
            'weight_kg' => (float) $this->weight_kg,
            'declared_value' => (float) ($this->declared_value ?? 0),
            'dimensions' => $this->dimensions,
            'hs_code' => $this->hs_code,
        ];
    }
}
