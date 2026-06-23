<?php

namespace App\Domains\Carrier\Enums;

enum TrackingEventType: string
{
    case REGISTERED = 'REGISTERED';
    case POSTED = 'POSTED';
    case IN_TRANSIT = 'IN_TRANSIT';
    case OUT_FOR_DELIVERY = 'OUT_FOR_DELIVERY';
    case DELIVERED = 'DELIVERED';
    case DELIVERY_FAILED = 'DELIVERY_FAILED';
    case RETURNED = 'RETURNED';
    case CANCELLED = 'CANCELLED';
    case UNKNOWN = 'UNKNOWN';

    public function label(): string
    {
        return match ($this) {
            self::REGISTERED => 'Registrado',
            self::POSTED => 'Postado',
            self::IN_TRANSIT => 'Em trânsito',
            self::OUT_FOR_DELIVERY => 'Saiu para entrega',
            self::DELIVERED => 'Entregue',
            self::DELIVERY_FAILED => 'Entrega falhou',
            self::RETURNED => 'Devolvido',
            self::CANCELLED => 'Cancelado',
            self::UNKNOWN => 'Desconhecido',
        };
    }

    public function isFinal(): bool
    {
        return match ($this) {
            self::DELIVERED, self::RETURNED, self::CANCELLED => true,
            default => false,
        };
    }
}
