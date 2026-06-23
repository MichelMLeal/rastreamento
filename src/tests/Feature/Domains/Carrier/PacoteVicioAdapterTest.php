<?php

namespace Tests\Feature\Domains\Carrier;

use App\Domains\Carrier\Adapters\PacoteVicioAdapter;
use App\Domains\Carrier\Exceptions\CarrierException;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class PacoteVicioAdapterTest extends TestCase
{
    private PacoteVicioAdapter $adapter;

    protected function setUp(): void
    {
        parent::setUp();
        $this->adapter = new PacoteVicioAdapter('test-key');
    }

    public function test_supports_correios_code(): void
    {
        $this->assertTrue($this->adapter->supports('AA123456789BR'));
        $this->assertTrue($this->adapter->supports('BR987654321BR'));
    }

    public function test_supports_aliexpress_code(): void
    {
        $this->assertTrue($this->adapter->supports('AB123456789CN'));
    }

    public function test_supports_shopee_code(): void
    {
        $this->assertTrue($this->adapter->supports('SPX123456'));
    }

    public function test_does_not_support_unknown_code(): void
    {
        $this->assertFalse($this->adapter->supports(''));
        $this->assertFalse($this->adapter->supports('XYZ'));
        $this->assertFalse($this->adapter->supports('123456'));
    }

    public function test_track_returns_dto_on_success(): void
    {
        Http::fake([
            'https://api.pacotevicio.dev/correios*' => Http::response([
                'status' => 'IN_TRANSIT',
                'carrier' => 'Correios',
                'delivered' => false,
                'events' => [
                    ['status' => 'IN_TRANSIT', 'date' => '2026-06-20', 'location' => 'São Paulo'],
                ],
            ]),
        ]);

        $dto = $this->adapter->track('AA123456789BR');

        $this->assertSame('AA123456789BR', $dto->trackingCode);
        $this->assertSame('IN_TRANSIT', $dto->status);
        $this->assertFalse($dto->delivered);
        $this->assertSame('Correios', $dto->carrier);
    }

    public function test_track_throws_on_http_error(): void
    {
        Http::fake([
            'https://api.pacotevicio.dev/correios*' => Http::response(null, 500),
        ]);

        $this->expectException(CarrierException::class);
        $this->adapter->track('AA123456789BR');
    }
}
