<?php

namespace Tests\Unit\Domains\Carrier;

use App\Domains\Carrier\DataTransferObjects\TrackingStatusDTO;
use PHPUnit\Framework\TestCase;

class TrackingStatusDTOTest extends TestCase
{
    public function test_fromArray_creates_dto_with_all_fields(): void
    {
        $dto = TrackingStatusDTO::fromArray('AA123456789BR', [
            'status' => 'DELIVERED',
            'location' => 'São Paulo',
            'city' => 'São Paulo',
            'state' => 'SP',
            'country' => 'Brasil',
            'original_status' => 'Objeto entregue ao destinatário',
            'carrier' => 'Correios',
            'estimated_delivery' => '2026-06-25',
            'last_update' => '2026-06-22 10:00:00',
            'delivered' => true,
            'events' => [['status' => 'Postado', 'date' => '2026-06-20']],
        ]);

        $this->assertSame('AA123456789BR', $dto->trackingCode);
        $this->assertSame('DELIVERED', $dto->status);
        $this->assertSame('São Paulo', $dto->location);
        $this->assertSame('São Paulo', $dto->city);
        $this->assertSame('SP', $dto->state);
        $this->assertSame('Brasil', $dto->country);
        $this->assertSame('Objeto entregue ao destinatário', $dto->originalStatus);
        $this->assertSame('Correios', $dto->carrier);
        $this->assertSame('2026-06-25', $dto->estimatedDelivery);
        $this->assertSame('2026-06-22 10:00:00', $dto->lastUpdate);
        $this->assertTrue($dto->delivered);
        $this->assertCount(1, $dto->events);
    }

    public function test_fromArray_defaults(): void
    {
        $dto = TrackingStatusDTO::fromArray('XX000000000BR', []);

        $this->assertSame('XX000000000BR', $dto->trackingCode);
        $this->assertSame('unknown', $dto->status);
        $this->assertNull($dto->location);
        $this->assertNull($dto->carrier);
        $this->assertFalse($dto->delivered);
        $this->assertEmpty($dto->events);
    }
}
