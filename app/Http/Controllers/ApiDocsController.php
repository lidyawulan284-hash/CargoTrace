<?php

namespace App\Http\Controllers;

use App\Models\Carrier;
use App\Models\Location;
use App\Models\Shipment;
use App\Models\ShipmentException;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class ApiDocsController extends Controller
{
    public function index(): View
    {
        $user = Auth::user();

        $sampleShipment = Shipment::query()
            ->when(! $user->canManageShipments(), fn ($q) => $q->where('customer_id', $user->id))
            ->orderBy('id')
            ->first();

        $sampleException = ShipmentException::query()
            ->when(! $user->canManageShipments(), function ($q) use ($user) {
                $q->whereHas('shipment', fn ($sq) => $sq->where('customer_id', $user->id));
            })
            ->orderBy('id')
            ->first();

        $sampleCustomer = User::where('role', 'customer')->orderBy('id')->first();
        $sampleCarrier = Carrier::where('is_active', true)->orderBy('id')->first();
        $locations = Location::orderBy('id')->take(2)->get();

        $samples = [
            'shipment_id' => $sampleShipment?->id ?? 1,
            'shipment_number' => $sampleShipment?->shipment_number ?? 'CT-2026-RORO-8841',
            'exception_id' => $sampleException?->id ?? 1,
            'customer_id' => $sampleCustomer?->id ?? $user->id,
            'carrier_id' => $sampleCarrier?->id ?? 1,
            'origin_id' => $locations->get(0)?->id ?? 1,
            'destination_id' => $locations->get(1)?->id ?? 2,
        ];

        return view('api_docs.index', compact('samples'));
    }

    public function downloadPostman(): BinaryFileResponse
    {
        $path = base_path('CargoTrace.postman_collection.json');
        abort_unless(is_file($path), 404, 'Postman collection file not found.');

        return response()->download($path, 'CargoTrace.postman_collection.json', [
            'Content-Type' => 'application/json',
        ]);
    }
}
