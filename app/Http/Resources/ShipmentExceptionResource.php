<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ShipmentExceptionResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'shipment_id' => $this->shipment_id,
            'tracking_event_id' => $this->tracking_event_id,
            'exception_type' => $this->exception_type,
            'severity' => $this->severity,
            'status' => $this->status,
            'description' => $this->description,
            'delay_impact_hours' => (int) $this->delay_impact_hours,
            'detected_at' => $this->detected_at?->toIso8601String(),
            'resolved_at' => $this->resolved_at?->toIso8601String(),
            'resolved_by' => $this->resolved_by,
            'resolution_notes' => $this->resolution_notes,
            'resolver' => UserResource::make($this->whenLoaded('resolver')),
            'tracking_event' => TrackingEventResource::make($this->whenLoaded('trackingEvent')),
            'created_at' => $this->created_at?->toIso8601String(),
        ];
    }
}
