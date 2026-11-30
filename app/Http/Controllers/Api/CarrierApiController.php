<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\StoreCarrierRequest;
use App\Http\Resources\CarrierResource;
use App\Models\Carrier;
use App\Services\AuditLogService;
use Illuminate\Http\JsonResponse;

class CarrierApiController extends Controller
{
    public function index(): JsonResponse
    {
        $carriers = Carrier::where('is_active', true)->orderBy('name')->get();

        return response()->json([
            'success' => true,
            'data' => CarrierResource::collection($carriers),
        ]);
    }

    public function store(StoreCarrierRequest $request): JsonResponse
    {
        $carrier = Carrier::create($request->validated());

        AuditLogService::log(
            action: 'CREATE',
            entityType: 'Carrier',
            entityId: $carrier->id,
            oldValues: null,
            newValues: $carrier->toArray(),
            actor: $request->user()
        );

        return response()->json([
            'success' => true,
            'message' => 'Carrier created successfully.',
            'data' => new CarrierResource($carrier),
        ], 201);
    }
}
