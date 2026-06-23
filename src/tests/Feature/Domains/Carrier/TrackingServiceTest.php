<?php

namespace Tests\Feature\Domains\Carrier;

use App\Domains\Carrier\Exceptions\CarrierException;
use App\Domains\Carrier\Services\TrackingService;
use App\Models\Tracking;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class TrackingServiceTest extends TestCase
{
    use RefreshDatabase;

    private TrackingService $service;

    protected function setUp(): void
    {
        parent::setUp();
        $this->service = app(TrackingService::class);
    }

    public function test_track_supports_code_and_persists(): void
    {
        Http::fake([
            'https://api.pacotevicio.dev/correios*' => Http::response([
                'status' => 'DELIVERED',
                'carrier' => 'Correios',
                'delivered' => true,
                'events' => [
                    ['status' => 'DELIVERED', 'date' => '2026-06-22'],
                ],
            ]),
        ]);

        $dto = $this->service->track('AA123456789BR');

        $this->assertSame('AA123456789BR', $dto->trackingCode);
        $this->assertSame('DELIVERED', $dto->status);
        $this->assertTrue($dto->delivered);

        $this->assertDatabaseHas('trackings', [
            'tracking_code' => 'AA123456789BR',
            'status' => 'DELIVERED',
            'delivered' => true,
        ]);
    }

    public function test_track_unsupported_code_throws_exception(): void
    {
        $this->expectException(CarrierException::class);
        $this->service->track('INVALID');
    }

    public function test_track_updates_existing_record(): void
    {
        $existing = Tracking::create([
            'tracking_code' => 'AA123456789BR',
            'carrier' => 'Correios',
            'status' => 'IN_TRANSIT',
            'delivered' => false,
        ]);

        Http::fake([
            'https://api.pacotevicio.dev/correios*' => Http::response([
                'status' => 'DELIVERED',
                'carrier' => 'Correios',
                'delivered' => true,
                'events' => [
                    ['status' => 'DELIVERED', 'date' => '2026-06-22'],
                ],
            ]),
        ]);

        $this->service->track('AA123456789BR');

        $this->assertDatabaseHas('trackings', [
            'tracking_code' => 'AA123456789BR',
            'status' => 'DELIVERED',
            'delivered' => true,
        ]);

        $this->assertDatabaseCount('trackings', 1);
    }
}
