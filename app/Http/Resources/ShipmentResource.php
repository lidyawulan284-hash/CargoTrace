<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ShipmentResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'shipment_number' => $this->shipment_number,
            'customer_id' => $this->customer_id,
            'carrier_id' => $this->carrier_id,
            'origin_id' => $this->origin_id,
            'destination_id' => $this->destination_id,
            'cargo_type' => $this->cargo_type,
            'total_weight_kg' => (float) $this->total_weight_kg,
            'total_volume_cbm' => (float) $this->total_volume_cbm,
            'expected_departure' => $this->expected_departure?->toIso8601String(),
            'expected_arrival' => $this->expected_arrival?->toIso8601String(),
            'actual_departure' => $this->actual_departure?->toIso8601String(),
            'actual_arrival' => $this->actual_arrival?->toIso8601String(),
            'estimated_arrival' => $this->estimated_arrival?->toIso8601String(),
            'status' => $this->status,
            'is_delayed' => (bool) $this->is_delayed,
            'delay_hours' => (int) $this->delay_hours,
            'delay_severity' => $this->delay_severity,
            'notes' => $this->notes,
            'customer' => UserResource::make($this->whenLoaded('customer')),
            'carrier' => CarrierResource::make($this->whenLoaded('carrier')),
            'origin' => LocationResource::make($this->whenLoaded('origin')),
            'destination' => LocationResource::make($this->whenLoaded('destination')),
            'items' => ShipmentItemResource::collection($this->whenLoaded('items')),
            'latest_tracking_event' => TrackingEventResource::make($this->whenLoaded('latestTrackingEvent')),
            'tracking_events' => TrackingEventResource::collection($this->whenLoaded('trackingEvents')),
            'exceptions' => ShipmentExceptionResource::collection($this->whenLoaded('exceptions')),
            'created_at' => $this->created_at?->toIso8601String(),
            'updated_at' => $this->updated_at?->toIso8601String(),
        ];
    }
}
