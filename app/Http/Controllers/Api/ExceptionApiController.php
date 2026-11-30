<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\StoreShipmentExceptionRequest;
use App\Http\Requests\Api\UpdateShipmentExceptionRequest;
use App\Http\Resources\ShipmentExceptionResource;
use App\Models\Shipment;
use App\Models\ShipmentException;
use App\Services\ExceptionService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class ExceptionApiController extends Controller
{
    public function __construct(
        protected ExceptionService $exceptionService
    ) {}

    public function index(Request $request, int|string $shipmentId): JsonResponse
    {
        $shipment = Shipment::find($shipmentId);
        if (! $shipment) {
            return response()->json([
                'success' => false,
                'message' => 'Shipment not found.',
            ], 404);
        }

        Gate::authorize('view', $shipment);

        $exceptions = $shipment->exceptions()
            ->with(['resolver', 'trackingEvent'])
            ->get();

        return response()->json([
            'success' => true,
            'data' => ShipmentExceptionResource::collection($exceptions),
        ]);
    }

    public function store(StoreShipmentExceptionRequest $request, int|string $shipmentId): JsonResponse
    {
        $shipment = Shipment::find($shipmentId);
        if (! $shipment) {
            return response()->json([
                'success' => false,
                'message' => 'Shipment not found.',
            ], 404);
        }

        Gate::authorize('manageExceptions', $shipment);

        $exception = $this->exceptionService->createException($shipment, $request->validated(), $request->user());
        $exception->load(['resolver', 'trackingEvent']);

        return response()->json([
            'success' => true,
            'message' => 'Shipment exception recorded successfully.',
            'data' => new ShipmentExceptionResource($exception),
        ], 201);
    }

    public function resolve(UpdateShipmentExceptionRequest $request, int|string $id): JsonResponse
    {
        $exception = ShipmentException::with('shipment')->find($id);
        if (! $exception) {
            return response()->json([
                'success' => false,
                'message' => 'Exception record not found.',
            ], 404);
        }

        Gate::authorize('manageExceptions', $exception->shipment);

        $validated = $request->validated();
        $targetStatus = $validated['status'] ?? ShipmentException::STATUS_RESOLVED;

        $updated = $this->exceptionService->updateStatus($exception, $targetStatus, $validated, $request->user());
        $updated->load(['resolver', 'trackingEvent']);

        return response()->json([
            'success' => true,
            'message' => "Exception marked as {$targetStatus}.",
            'data' => new ShipmentExceptionResource($updated),
        ]);
    }
}
