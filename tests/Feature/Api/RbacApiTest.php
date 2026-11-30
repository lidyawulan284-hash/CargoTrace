<?php

namespace Tests\Feature\Api;

use App\Models\Carrier;
use App\Models\Location;
use App\Models\Shipment;
use App\Models\ShipmentException;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class RbacApiTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;

    protected User $operator;

    protected User $customerA;

    protected User $customerB;

    protected Carrier $carrier;

    protected Location $origin;

    protected Location $destination;

    protected Shipment $shipmentA;

    protected Shipment $shipmentB;

    protected function setUp(): void
    {
        parent::setUp();

        Http::fake([
            '*' => Http::response(['current' => ['temperature_2m' => 27.0, 'weather_code' => 0, 'wind_speed_10m' => 11]], 200),
        ]);

        $this->admin = User::factory()->create(['role' => 'admin']);
        $this->operator = User::factory()->create(['role' => 'operator']);
        $this->customerA = User::factory()->create(['role' => 'customer']);
        $this->customerB = User::factory()->create(['role' => 'customer']);

        $this->carrier = Carrier::create([
            'code' => 'WWL',
            'name' => 'Wallenius Wilhelmsen',
            'service_type' => 'RORO_SEA',
            'is_active' => true,
        ]);

        $this->origin = Location::create([
            'code' => 'IDTPP',
            'name' => 'Jakarta Car Terminal',
            'type' => 'PORT',
            'city' => 'Jakarta',
            'country' => 'Indonesia',
            'latitude' => -6.0967,
            'longitude' => 106.8858,
        ]);

        $this->destination = Location::create([
            'code' => 'NLRTM',
            'name' => 'Rotterdam EV Hub',
            'type' => 'PORT',
            'city' => 'Rotterdam',
            'country' => 'Netherlands',
            'latitude' => 51.9054,
            'longitude' => 4.4666,
        ]);

        $this->shipmentA = Shipment::create([
            'shipment_number' => 'CT-RBAC-A01',
            'customer_id' => $this->customerA->id,
            'carrier_id' => $this->carrier->id,
            'origin_id' => $this->origin->id,
            'destination_id' => $this->destination->id,
            'cargo_type' => 'CBU_EV',
            'total_weight_kg' => 5000,
            'total_volume_cbm' => 32,
            'expected_departure' => now(),
            'expected_arrival' => now()->addDays(10),
            'status' => Shipment::STATUS_CREATED,
        ]);

        $this->shipmentB = Shipment::create([
            'shipment_number' => 'CT-RBAC-B01',
            'customer_id' => $this->customerB->id,
            'carrier_id' => $this->carrier->id,
            'origin_id' => $this->origin->id,
            'destination_id' => $this->destination->id,
            'cargo_type' => 'LUXURY_CAR',
            'total_weight_kg' => 3000,
            'total_volume_cbm' => 20,
            'expected_departure' => now(),
            'expected_arrival' => now()->addDays(12),
            'status' => Shipment::STATUS_BOOKED,
        ]);
    }

    public function test_customer_can_only_read_own_shipment_tracking_and_exceptions(): void
    {
        Sanctum::actingAs($this->customerA);

        // Allowed on own shipment
        $this->getJson('/api/shipments')
            ->assertStatus(200)
            ->assertJsonPath('meta.total', 1)
            ->assertJsonPath('data.0.shipment_number', 'CT-RBAC-A01');

        $this->getJson("/api/shipments/{$this->shipmentA->id}")->assertStatus(200);
        $this->getJson("/api/shipments/{$this->shipmentA->id}/tracking")->assertStatus(200);
        $this->getJson("/api/shipments/{$this->shipmentA->id}/exceptions")->assertStatus(200);

        // Forbidden (403) on another customer's shipment
        $this->getJson("/api/shipments/{$this->shipmentB->id}")->assertStatus(403);
        $this->getJson("/api/shipments/{$this->shipmentB->id}/tracking")->assertStatus(403);
        $this->getJson("/api/shipments/{$this->shipmentB->id}/exceptions")->assertStatus(403);
    }

    public function test_customer_is_forbidden_from_all_mutation_endpoints(): void
    {
        $exception = ShipmentException::create([
            'shipment_id' => $this->shipmentA->id,
            'exception_type' => ShipmentException::TYPE_CUSTOMS_HOLD,
            'severity' => ShipmentException::SEVERITY_MEDIUM,
            'status' => ShipmentException::STATUS_OPEN,
            'description' => 'Pending document check.',
            'delay_impact_hours' => 6,
            'detected_at' => now(),
        ]);

        Sanctum::actingAs($this->customerA);

        $this->postJson('/api/shipments', [
            'customer_id' => $this->customerA->id,
            'carrier_id' => $this->carrier->id,
            'origin_id' => $this->origin->id,
            'destination_id' => $this->destination->id,
            'cargo_type' => 'CBU_EV',
            'total_weight_kg' => 1000,
            'total_volume_cbm' => 10,
            'expected_departure' => now()->toIso8601String(),
            'expected_arrival' => now()->addDays(5)->toIso8601String(),
        ])->assertStatus(403);

        $this->patchJson("/api/shipments/{$this->shipmentA->id}", ['notes' => 'Hacked'])->assertStatus(403);
        $this->deleteJson("/api/shipments/{$this->shipmentA->id}")->assertStatus(403);

        $this->postJson("/api/shipments/{$this->shipmentA->id}/tracking", [
            'event_type' => 'BOOKED',
            'status' => Shipment::STATUS_BOOKED,
            'location_name' => 'Jakarta',
            'event_time' => now()->toIso8601String(),
            'description' => 'Unauthorized tracking post.',
        ])->assertStatus(403);

        $this->postJson("/api/shipments/{$this->shipmentA->id}/exceptions", [
            'exception_type' => ShipmentException::TYPE_WEATHER_DELAY,
            'severity' => 'LOW',
            'description' => 'Unauthorized exception.',
        ])->assertStatus(403);

        $this->patchJson("/api/exceptions/{$exception->id}", [
            'status' => ShipmentException::STATUS_RESOLVED,
            'resolution_notes' => 'Unauthorized resolution.',
        ])->assertStatus(403);

        $this->postJson('/api/carriers', [
            'code' => 'NYK',
            'name' => 'NYK Line',
            'service_type' => 'RORO_SEA',
        ])->assertStatus(403);

        $this->postJson('/api/locations', [
            'code' => 'SGSIN',
            'name' => 'Singapore PSA',
            'type' => 'PORT',
            'city' => 'Singapore',
            'country' => 'Singapore',
            'latitude' => 1.264,
            'longitude' => 103.822,
        ])->assertStatus(403);
    }

    public function test_operator_cannot_manage_admin_resources_while_admin_has_full_access(): void
    {
        Sanctum::actingAs($this->operator);

        $this->deleteJson("/api/shipments/{$this->shipmentA->id}")->assertStatus(403);
        $this->postJson('/api/carriers', [
            'code' => 'NYK',
            'name' => 'NYK Line',
            'service_type' => 'RORO_SEA',
        ])->assertStatus(403);
        $this->postJson('/api/locations', [
            'code' => 'SGSIN',
            'name' => 'Singapore PSA',
            'type' => 'PORT',
            'city' => 'Singapore',
            'country' => 'Singapore',
            'latitude' => 1.264,
            'longitude' => 103.822,
        ])->assertStatus(403);

        // Admin can create carriers, locations, and delete shipments
        Sanctum::actingAs($this->admin);

        $this->postJson('/api/carriers', [
            'code' => 'NYK',
            'name' => 'NYK Line',
            'service_type' => 'RORO_SEA',
        ])->assertStatus(201)->assertJsonPath('data.code', 'NYK');

        $this->postJson('/api/locations', [
            'code' => 'SGSIN',
            'name' => 'Singapore PSA',
            'type' => 'PORT',
            'city' => 'Singapore',
            'country' => 'Singapore',
            'latitude' => 1.264,
            'longitude' => 103.822,
        ])->assertStatus(201)->assertJsonPath('data.code', 'SGSIN');

        $this->deleteJson("/api/shipments/{$this->shipmentB->id}")
            ->assertStatus(200)
            ->assertJsonPath('success', true);
    }
}
