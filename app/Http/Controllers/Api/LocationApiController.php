<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\StoreLocationRequest;
use App\Http\Resources\LocationResource;
use App\Models\Location;
use App\Services\AuditLogService;
use Illuminate\Http\JsonResponse;

class LocationApiController extends Controller
{
    public function index(): JsonResponse
    {
        $locations = Location::orderBy('name')->get();

        return response()->json([
            'success' => true,
            'data' => LocationResource::collection($locations),
        ]);
    }

    public function store(StoreLocationRequest $request): JsonResponse
    {
        $location = Location::create($request->validated());

        AuditLogService::log(
            action: 'CREATE',
            entityType: 'Location',
            entityId: $location->id,
            oldValues: null,
            newValues: $location->toArray(),
            actor: $request->user()
        );

        return response()->json([
            'success' => true,
            'message' => 'Location created successfully.',
            'data' => new LocationResource($location),
        ], 201);
    }
}
