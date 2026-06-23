<?php

namespace App\Domains\Carrier\DataTransferObjects;

use App\Domains\Carrier\Enums\TrackingEventType;

class TrackingStatusDTO
{
    public function __construct(
        public readonly string $trackingCode,
        public readonly string $status,
        public readonly ?string $location = null,
        public readonly ?string $city = null,
        public readonly ?string $state = null,
        public readonly ?string $country = null,
        public readonly ?string $originalStatus = null,
        public readonly ?string $carrier = null,
        public readonly ?string $estimatedDelivery = null,
        public readonly ?string $lastUpdate = null,
        public readonly bool $delivered = false,
        public readonly array $events = [],
    ) {}

    public static function fromArray(string $trackingCode, array $data): self
    {
        return new self(
            trackingCode: $trackingCode,
            status: $data['status'] ?? 'unknown',
            location: $data['location'] ?? null,
            city: $data['city'] ?? null,
            state: $data['state'] ?? null,
            country: $data['country'] ?? null,
            originalStatus: $data['original_status'] ?? null,
            carrier: $data['carrier'] ?? null,
            estimatedDelivery: $data['estimated_delivery'] ?? null,
            lastUpdate: $data['last_update'] ?? null,
            delivered: ($data['delivered'] ?? false) === true,
            events: $data['events'] ?? [],
        );
    }
}
