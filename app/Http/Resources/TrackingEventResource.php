<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TrackingEventResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'shipment_id' => $this->shipment_id,
            'event_type' => $this->event_type,
            'status' => $this->status,
            'location_name' => $this->location_name,
            'location_id' => $this->location_id,
            'latitude' => $this->latitude !== null ? (float) $this->latitude : null,
            'longitude' => $this->longitude !== null ? (float) $this->longitude : null,
            'event_time' => $this->event_time?->toIso8601String(),
            'description' => $this->description,
            'is_exception' => (bool) $this->is_exception,
            'created_by' => $this->created_by,
            'location' => LocationResource::make($this->whenLoaded('location')),
            'creator' => UserResource::make($this->whenLoaded('creator')),
            'created_at' => $this->created_at?->toIso8601String(),
        ];
    }
}
