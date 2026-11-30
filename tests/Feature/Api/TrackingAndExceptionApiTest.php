<?php

namespace Tests\Feature\Api;

use App\Models\Carrier;
use App\Models\Location;
use App\Models\Shipment;
use App\Models\ShipmentException;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class TrackingAndExceptionApiTest extends TestCase
{
    use RefreshDatabase;

    protected User $operator;

    protected User $customer;

    protected Carrier $carrier;

    protected Location $origin;

    protected Location $destination;

    protected Shipment $shipment;

    protected function setUp(): void
    {
        parent::setUp();

        $this->operator = User::factory()->create(['role' => 'operator']);
        $this->customer = User::factory()->create(['role' => 'customer']);
        $this->carrier = Carrier::create(['code' => 'WWL', 'name' => 'Wallenius Wilhelmsen', 'service_type' => 'RORO_SEA', 'is_active' => true]);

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

        $this->shipment = Shipment::create([
            'shipment_number' => 'CT-FSM-001',
            'customer_id' => $this->customer->id,
            'carrier_id' => $this->carrier->id,
            'origin_id' => $this->origin->id,
            'destination_id' => $this->destination->id,
            'cargo_type' => 'CBU_EV',
            'total_weight_kg' => 8000,
            'total_volume_cbm' => 50,
            'expected_departure' => now()->addDay(),
            'expected_arrival' => now()->addDays(10),
            'estimated_arrival' => now()->addDays(10),
            'status' => Shipment::STATUS_CREATED,
        ]);
    }

    public function test_tracking_rejects_invalid_status_skip_from_created_to_delivered(): void
    {
        Sanctum::actingAs($this->operator);

        $this->postJson("/api/shipments/{$this->shipment->id}/tracking", [
            'event_type' => 'DELIVERED',
            'status' => Shipment::STATUS_DELIVERED,
            'location_name' => 'Rotterdam EV Hub',
            'event_time' => now()->addHours(2)->toDateTimeString(),
            'description' => 'Invalid skip directly to DELIVERED.',
        ])->assertStatus(422)
            ->assertJsonPath('success', false)
            ->assertJsonValidationErrors('status');

        $this->assertEquals(Shipment::STATUS_CREATED, $this->shipment->fresh()->status);
    }

    public function test_tracking_enforces_chronological_append_only_fsm_and_blocks_terminal_reversion(): void
    {
        Sanctum::actingAs($this->operator);

        $baseTime = now()->addHour();
        $steps = [
            ['event_type' => 'BOOKING_CONFIRMED', 'status' => Shipment::STATUS_BOOKED, 'location_name' => 'Jakarta Car Terminal', 'offset' => 1],
            ['event_type' => 'PICKED_UP', 'status' => Shipment::STATUS_PICKED_UP, 'location_name' => 'Jakarta Ro-Ro Ramp', 'offset' => 2],
            ['event_type' => 'DEPARTED', 'status' => Shipment::STATUS_IN_TRANSIT, 'location_name' => 'Malacca Strait', 'offset' => 3],
            ['event_type' => 'DELIVERED', 'status' => Shipment::STATUS_DELIVERED, 'location_name' => 'Rotterdam EV Hub', 'offset' => 4],
        ];

        foreach ($steps as $step) {
            $this->postJson("/api/shipments/{$this->shipment->id}/tracking", [
                'event_type' => $step['event_type'],
                'status' => $step['status'],
                'location_name' => $step['location_name'],
                'event_time' => $baseTime->copy()->addHours($step['offset'])->toDateTimeString(),
                'description' => "Checkpoint {$step['status']}",
            ])->assertStatus(201)
                ->assertJsonPath('data.status', $step['status']);
        }

        // All 4 historical events preserved in chronological order (append-only)
        $this->getJson("/api/shipments/{$this->shipment->id}/tracking")
            ->assertStatus(200)
            ->assertJsonPath('data.current_status', Shipment::STATUS_DELIVERED)
            ->assertJsonCount(4, 'data.events')
            ->assertJsonPath('data.events.0.status', Shipment::STATUS_BOOKED)
            ->assertJsonPath('data.events.3.status', Shipment::STATUS_DELIVERED);

        // Modifying a DELIVERED shipment must fail with 422
        $this->postJson("/api/shipments/{$this->shipment->id}/tracking", [
            'event_type' => 'REOPEN',
            'status' => Shipment::STATUS_IN_TRANSIT,
            'location_name' => 'Rotterdam EV Hub',
            'event_time' => $baseTime->copy()->addHours(6)->toDateTimeString(),
            'description' => 'Cannot revert terminal DELIVERED shipment.',
        ])->assertStatus(422)
            ->assertJsonValidationErrors('status');
    }

    public function test_tracking_rejects_backdated_event_timestamp(): void
    {
        Sanctum::actingAs($this->operator);

        $firstTime = now()->addHours(4);

        $this->postJson("/api/shipments/{$this->shipment->id}/tracking", [
            'event_type' => 'BOOKED',
            'status' => Shipment::STATUS_BOOKED,
            'location_name' => 'Jakarta Car Terminal',
            'event_time' => $firstTime->toDateTimeString(),
            'description' => 'Booked space on vessel.',
        ])->assertStatus(201);

        $this->postJson("/api/shipments/{$this->shipment->id}/tracking", [
            'event_type' => 'PICKED_UP',
            'status' => Shipment::STATUS_PICKED_UP,
            'location_name' => 'Jakarta Car Terminal',
            'event_time' => $firstTime->copy()->subHours(2)->toDateTimeString(),
            'description' => 'Backdated checkpoint.',
        ])->assertStatus(422)
            ->assertJsonValidationErrors('event_time');
    }

    public function test_exception_creation_updates_eta_delay_and_records_resolution_timestamp(): void
    {
        Sanctum::actingAs($this->operator);

        // Invalid exception type rejected with 422
        $this->postJson("/api/shipments/{$this->shipment->id}/exceptions", [
            'exception_type' => 'UNKNOWN_ISSUE',
            'severity' => 'HIGH',
            'description' => 'Invalid type.',
        ])->assertStatus(422)
            ->assertJsonValidationErrors('exception_type');

        // Valid exception creation defaults to OPEN and applies +18h delay to ETA
        $created = $this->postJson("/api/shipments/{$this->shipment->id}/exceptions", [
            'exception_type' => ShipmentException::TYPE_CUSTOMS_HOLD,
            'severity' => ShipmentException::SEVERITY_HIGH,
            'description' => 'EU homologation inspection hold.',
            'delay_impact_hours' => 18,
        ]);

        $created->assertStatus(201)
            ->assertJsonPath('data.status', ShipmentException::STATUS_OPEN)
            ->assertJsonPath('data.exception_type', ShipmentException::TYPE_CUSTOMS_HOLD);

        $this->shipment->refresh();
        $this->assertTrue($this->shipment->is_delayed);
        $this->assertEquals(18, $this->shipment->delay_hours);
        $this->assertEquals('MEDIUM', $this->shipment->delay_severity);

        $exceptionId = $created->json('data.id');

        // Transition OPEN -> INVESTIGATING
        $this->patchJson("/api/exceptions/{$exceptionId}", [
            'status' => ShipmentException::STATUS_INVESTIGATING,
            'resolution_notes' => 'Broker reviewing paperwork.',
        ])->assertStatus(200)
            ->assertJsonPath('data.status', ShipmentException::STATUS_INVESTIGATING)
            ->assertJsonPath('data.resolved_at', null);

        // Transition INVESTIGATING -> RESOLVED records resolved_at and resolved_by
        $resolved = $this->patchJson("/api/exceptions/{$exceptionId}", [
            'status' => ShipmentException::STATUS_RESOLVED,
            'resolution_notes' => 'Customs clearance approved and released.',
        ]);

        $resolved->assertStatus(200)
            ->assertJsonPath('data.status', ShipmentException::STATUS_RESOLVED)
            ->assertJsonPath('data.resolved_by', $this->operator->id);

        $this->assertNotNull($resolved->json('data.resolved_at'));
    }
}
