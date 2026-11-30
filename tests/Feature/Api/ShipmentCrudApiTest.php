<?php

namespace Tests\Feature\Api;

use App\Models\Carrier;
use App\Models\Location;
use App\Models\Shipment;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class ShipmentCrudApiTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;

    protected User $operator;

    protected User $customer;

    protected Carrier $carrierSea;

    protected Carrier $carrierAir;

    protected Location $jakarta;

    protected Location $rotterdam;

    protected Location $frankfurt;

    protected function setUp(): void
    {
        parent::setUp();

        Http::fake([
            '*' => Http::response(['current' => ['temperature_2m' => 25.5, 'weather_code' => 1, 'wind_speed_10m' => 14]], 200),
        ]);

        $this->admin = User::factory()->create(['role' => 'admin']);
        $this->operator = User::factory()->create(['role' => 'operator']);
        $this->customer = User::factory()->create(['role' => 'customer']);

        $this->carrierSea = Carrier::create(['code' => 'WWL', 'name' => 'Wallenius Wilhelmsen', 'service_type' => 'RORO_SEA', 'is_active' => true]);
        $this->carrierAir = Carrier::create(['code' => 'CV', 'name' => 'Cargolux', 'service_type' => 'AIR_FREIGHT', 'is_active' => true]);

        $this->jakarta = Location::create([
            'code' => 'IDTPP',
            'name' => 'Jakarta Car Terminal',
            'type' => 'PORT',
            'city' => 'Jakarta',
            'country' => 'Indonesia',
            'latitude' => -6.0967,
            'longitude' => 106.8858,
        ]);

        $this->rotterdam = Location::create([
            'code' => 'NLRTM',
            'name' => 'Rotterdam EV Hub',
            'type' => 'PORT',
            'city' => 'Rotterdam',
            'country' => 'Netherlands',
            'latitude' => 51.9054,
            'longitude' => 4.4666,
        ]);

        $this->frankfurt = Location::create([
            'code' => 'DEFRA',
            'name' => 'Frankfurt Air Cargo',
            'type' => 'AIRPORT',
            'city' => 'Frankfurt',
            'country' => 'Germany',
            'latitude' => 50.0379,
            'longitude' => 8.5621,
        ]);
    }

    public function test_shipment_crud_lifecycle_and_404_handling(): void
    {
        config(['app.debug' => false]);
        Sanctum::actingAs($this->operator);

        // Create (initial status must be CREATED, status 201)
        $created = $this->postJson('/api/shipments', [
            'shipment_number' => 'CT-CRUD-001',
            'customer_id' => $this->customer->id,
            'carrier_id' => $this->carrierSea->id,
            'origin_id' => $this->jakarta->id,
            'destination_id' => $this->rotterdam->id,
            'cargo_type' => 'CBU_EV',
            'total_weight_kg' => 12500,
            'total_volume_cbm' => 85,
            'expected_departure' => now()->addDay()->toIso8601String(),
            'expected_arrival' => now()->addDays(14)->toIso8601String(),
            'notes' => 'Initial booking',
        ]);

        $created->assertStatus(201)
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.shipment_number', 'CT-CRUD-001')
            ->assertJsonPath('data.status', Shipment::STATUS_CREATED);

        $shipmentId = $created->json('data.id');

        // Read (200)
        $this->getJson("/api/shipments/{$shipmentId}")
            ->assertStatus(200)
            ->assertJsonPath('data.shipment_number', 'CT-CRUD-001')
            ->assertJsonStructure(['success', 'data', 'summary', 'weather']);

        // Missing ID returns 404 JSON without stack trace
        $this->getJson('/api/shipments/999999')
            ->assertStatus(404)
            ->assertJsonPath('success', false)
            ->assertJsonMissingPath('trace');

        // Update via PUT & PATCH (200)
        $this->putJson("/api/shipments/{$shipmentId}", [
            'notes' => 'Updated via PUT',
            'total_weight_kg' => 13000,
        ])->assertStatus(200)
            ->assertJsonPath('data.notes', 'Updated via PUT')
            ->assertJsonPath('data.total_weight_kg', 13000);

        $this->patchJson("/api/shipments/{$shipmentId}", [
            'notes' => 'Updated via PATCH',
        ])->assertStatus(200)
            ->assertJsonPath('data.notes', 'Updated via PATCH');

        // Delete (Admin only -> 200)
        Sanctum::actingAs($this->admin);
        $this->deleteJson("/api/shipments/{$shipmentId}")
            ->assertStatus(200)
            ->assertJsonPath('success', true);

        $this->assertSoftDeleted('shipments', ['id' => $shipmentId]);
    }

    public function test_create_shipment_returns_422_on_validation_errors(): void
    {
        Sanctum::actingAs($this->operator);

        $this->postJson('/api/shipments', [
            'customer_id' => $this->customer->id,
            'carrier_id' => $this->carrierSea->id,
            'origin_id' => $this->jakarta->id,
            'destination_id' => $this->jakarta->id, // invalid: same as origin
            'cargo_type' => '',
            'total_weight_kg' => -50,
            'total_volume_cbm' => 10,
            'expected_departure' => now()->addDays(10)->toIso8601String(),
            'expected_arrival' => now()->addDays(2)->toIso8601String(), // invalid: before departure
        ])->assertStatus(422)
            ->assertJsonPath('success', false)
            ->assertJsonValidationErrors(['destination_id', 'cargo_type', 'total_weight_kg', 'expected_arrival']);
    }

    public function test_shipments_index_supports_filtering_search_sorting_and_pagination(): void
    {
        Shipment::create([
            'shipment_number' => 'CT-FILTER-SEA',
            'customer_id' => $this->customer->id,
            'carrier_id' => $this->carrierSea->id,
            'origin_id' => $this->jakarta->id,
            'destination_id' => $this->rotterdam->id,
            'cargo_type' => 'CBU_EV',
            'total_weight_kg' => 9000,
            'total_volume_cbm' => 60,
            'expected_departure' => '2026-12-01 08:00:00',
            'expected_arrival' => '2026-12-15 18:00:00',
            'status' => Shipment::STATUS_IN_TRANSIT,
            'is_delayed' => true,
            'delay_hours' => 16,
            'delay_severity' => 'MEDIUM',
        ]);

        Shipment::create([
            'shipment_number' => 'CT-FILTER-AIR',
            'customer_id' => $this->customer->id,
            'carrier_id' => $this->carrierAir->id,
            'origin_id' => $this->jakarta->id,
            'destination_id' => $this->frankfurt->id,
            'cargo_type' => 'MOTORSPORT_AIR',
            'total_weight_kg' => 2500,
            'total_volume_cbm' => 20,
            'expected_departure' => '2026-12-10 08:00:00',
            'expected_arrival' => '2026-12-12 18:00:00',
            'status' => Shipment::STATUS_BOOKED,
            'is_delayed' => false,
            'delay_hours' => 0,
            'delay_severity' => 'NONE',
        ]);

        Sanctum::actingAs($this->admin);

        // Filter by status, carrier_id, origin, destination, is_delayed
        $this->getJson("/api/shipments?status=IN_TRANSIT&carrier_id={$this->carrierSea->id}&origin=IDTPP&destination=NLRTM&is_delayed=1")
            ->assertStatus(200)
            ->assertJsonPath('meta.total', 1)
            ->assertJsonPath('data.0.shipment_number', 'CT-FILTER-SEA');

        // Filter by date range + search
        $this->getJson('/api/shipments?date_from=2026-12-09&date_to=2026-12-13&search=FILTER-AIR')
            ->assertStatus(200)
            ->assertJsonPath('meta.total', 1)
            ->assertJsonPath('data.0.shipment_number', 'CT-FILTER-AIR');

        // Server-side pagination and sorting
        $this->getJson('/api/shipments?sort_by=shipment_number&sort_dir=asc&per_page=1&page=1')
            ->assertStatus(200)
            ->assertJsonPath('meta.total', 2)
            ->assertJsonPath('meta.per_page', 1)
            ->assertJsonPath('meta.last_page', 2)
            ->assertJsonPath('data.0.shipment_number', 'CT-FILTER-AIR');
    }
}
