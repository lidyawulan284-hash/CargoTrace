<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\GeocodeLookupRequest;
use App\Services\ExternalGeocodingService;
use Illuminate\Http\JsonResponse;

class GeocodeApiController extends Controller
{
    public function __construct(
        protected ExternalGeocodingService $geocodingService
    ) {}

    public function lookup(GeocodeLookupRequest $request): JsonResponse
    {
        $result = $this->geocodingService->geocode($request->validated()['q']);

        return response()->json([
            'success' => $result['status'] === 'success',
            'data' => $result,
        ]);
    }
}
