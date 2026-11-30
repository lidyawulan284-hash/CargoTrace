<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\StoreTrackingEventRequest;
use App\Http\Resources\LocationResource;
use App\Http\Resources\TrackingEventResource;
use App\Models\Shipment;
use App\Services\TrackingService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class TrackingApiController extends Controller
{
    public function __construct(
        protected TrackingService $trackingService
    ) {}

    public function index(Request $request, int|string $shipmentId): JsonResponse
    {
        $shipment = Shipment::with(['origin', 'destination', 'latestTrackingEvent'])->find($shipmentId);
        if (! $shipment) {
            return response()->json([
                'success' => false,
                'message' => 'Shipment not found.',
            ], 404);
        }

        Gate::authorize('view', $shipment);

        $events = $shipment->trackingEvents()
            ->with(['location', 'creator'])
            ->orderBy('event_time', 'asc')
            ->get();

        return response()->json([
            'success' => true,
            'data' => [
                'shipment_number' => $shipment->shipment_number,
                'current_status' => $shipment->status,
                'is_delayed' => (bool) $shipment->is_delayed,
                'delay_hours' => (int) $shipment->delay_hours,
                'delay_severity' => $shipment->delay_severity,
                'origin' => $shipment->origin ? new LocationResource($shipment->origin) : null,
                'destination' => $shipment->destination ? new LocationResource($shipment->destination) : null,
                'current_coordinates' => $shipment->getCurrentCoordinates(),
                'events' => TrackingEventResource::collection($events),
            ],
        ]);
    }

    public function store(StoreTrackingEventRequest $request, int|string $shipmentId): JsonResponse
    {
        $shipment = Shipment::find($shipmentId);
        if (! $shipment) {
            return response()->json([
                'success' => false,
                'message' => 'Shipment not found.',
            ], 404);
        }

        Gate::authorize('update', $shipment);

        $event = $this->trackingService->addEvent($shipment, $request->validated(), $request->user());
        $event->load(['location', 'creator']);

        return response()->json([
            'success' => true,
            'message' => 'Tracking event logged successfully.',
            'data' => new TrackingEventResource($event),
        ], 201);
    }
}
