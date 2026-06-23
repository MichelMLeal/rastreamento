<?php

namespace Tests\Unit\Domains\Carrier;

use App\Domains\Carrier\Enums\TrackingEventType;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class TrackingEventTypeTest extends TestCase
{
    public function test_label_returns_portuguese_for_each_case(): void
    {
        $this->assertSame('Registrado', TrackingEventType::REGISTERED->label());
        $this->assertSame('Postado', TrackingEventType::POSTED->label());
        $this->assertSame('Em trânsito', TrackingEventType::IN_TRANSIT->label());
        $this->assertSame('Saiu para entrega', TrackingEventType::OUT_FOR_DELIVERY->label());
        $this->assertSame('Entregue', TrackingEventType::DELIVERED->label());
        $this->assertSame('Entrega falhou', TrackingEventType::DELIVERY_FAILED->label());
        $this->assertSame('Devolvido', TrackingEventType::RETURNED->label());
        $this->assertSame('Cancelado', TrackingEventType::CANCELLED->label());
        $this->assertSame('Desconhecido', TrackingEventType::UNKNOWN->label());
    }

    #[DataProvider('finalStatusProvider')]
    public function test_isFinal(TrackingEventType $type, bool $expected): void
    {
        $this->assertSame($expected, $type->isFinal());
    }

    /**
     * @return array<string, array{0: TrackingEventType, 1: bool}>
     */
    public static function finalStatusProvider(): array
    {
        return [
            'registered' => [TrackingEventType::REGISTERED, false],
            'posted' => [TrackingEventType::POSTED, false],
            'in_transit' => [TrackingEventType::IN_TRANSIT, false],
            'out_for_delivery' => [TrackingEventType::OUT_FOR_DELIVERY, false],
            'delivered' => [TrackingEventType::DELIVERED, true],
            'delivery_failed' => [TrackingEventType::DELIVERY_FAILED, false],
            'returned' => [TrackingEventType::RETURNED, true],
            'cancelled' => [TrackingEventType::CANCELLED, true],
            'unknown' => [TrackingEventType::UNKNOWN, false],
        ];
    }
}
