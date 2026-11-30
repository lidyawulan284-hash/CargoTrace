<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\StoreShipmentRequest;
use App\Http\Requests\Api\UpdateShipmentRequest;
use App\Http\Resources\ShipmentResource;
use App\Models\Shipment;
use App\Services\ExternalWeatherService;
use App\Services\ShipmentService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class ShipmentApiController extends Controller
{
    public function __construct(
        protected ShipmentService $shipmentService,
        protected ExternalWeatherService $weatherService
    ) {}

    public function index(Request $request): JsonResponse
    {
        Gate::authorize('viewAny', Shipment::class);

        $shipments = $this->shipmentService->searchShipments(
            filters: $request->all(),
            forUser: $request->user(),
            perPage: min(max((int) $request->get('per_page', 15), 1), 100)
        );

        return response()->json([
            'success' => true,
            'data' => ShipmentResource::collection($shipments->items()),
            'meta' => [
                'current_page' => $shipments->currentPage(),
                'last_page' => $shipments->lastPage(),
                'per_page' => $shipments->perPage(),
                'total' => $shipments->total(),
            ],
        ]);
    }

    public function store(StoreShipmentRequest $request): JsonResponse
    {
        $shipment = $this->shipmentService->createShipment($request->validated(), $request->user());

        return response()->json([
            'success' => true,
            'message' => 'Shipment created successfully.',
            'data' => new ShipmentResource($shipment),
        ], 201);
    }

    public function show(Request $request, int|string $id): JsonResponse
    {
        $shipment = Shipment::with([
            'customer',
            'carrier',
            'origin',
            'destination',
            'items',
            'trackingEvents.creator',
            'exceptions.resolver',
        ])->find($id);

        if (! $shipment) {
            return response()->json([
                'success' => false,
                'message' => 'Shipment not found.',
            ], 404);
        }

        Gate::authorize('view', $shipment);

        $coords = $shipment->getCurrentCoordinates();
        $weather = $coords
            ? $this->weatherService->getWeather(
                latitude: $coords['lat'],
                longitude: $coords['lng'],
                locationName: $coords['location']
            )
            : null;

        return response()->json([
            'success' => true,
            'data' => new ShipmentResource($shipment),
            'summary' => $this->shipmentService->getShipmentSummary($shipment),
            'weather' => $weather,
        ]);
    }

    public function update(UpdateShipmentRequest $request, int|string $id): JsonResponse
    {
        $shipment = Shipment::find($id);
        if (! $shipment) {
            return response()->json([
                'success' => false,
                'message' => 'Shipment not found.',
            ], 404);
        }

        Gate::authorize('update', $shipment);

        $updated = $this->shipmentService->updateShipment($shipment, $request->validated());

        return response()->json([
            'success' => true,
            'message' => 'Shipment updated successfully.',
            'data' => new ShipmentResource($updated),
        ]);
    }

    public function destroy(Request $request, int|string $id): JsonResponse
    {
        $shipment = Shipment::find($id);
        if (! $shipment) {
            return response()->json([
                'success' => false,
                'message' => 'Shipment not found.',
            ], 404);
        }

        Gate::authorize('delete', $shipment);

        $this->shipmentService->deleteShipment($shipment);

        return response()->json([
            'success' => true,
            'message' => 'Shipment deleted successfully.',
        ]);
    }
}
