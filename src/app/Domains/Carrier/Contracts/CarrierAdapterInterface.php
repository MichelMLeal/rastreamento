<?php

namespace App\Domains\Carrier\Contracts;

use App\Domains\Carrier\DataTransferObjects\TrackingStatusDTO;

interface CarrierAdapterInterface
{
    public function track(string $trackingCode): TrackingStatusDTO;

    public function supports(string $trackingCode): bool;
}
