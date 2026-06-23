<?php

namespace App\Domains\Carrier\Contracts;

use App\Models\Tracking;

interface TrackingRepositoryInterface
{
    public function findByCode(string $trackingCode): ?Tracking;

    public function save(Tracking $tracking): Tracking;

    public function updateLastCheck(Tracking $tracking): Tracking;
}
