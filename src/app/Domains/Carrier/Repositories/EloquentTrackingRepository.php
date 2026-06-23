<?php

namespace App\Domains\Carrier\Repositories;

use App\Domains\Carrier\Contracts\TrackingRepositoryInterface;
use App\Models\Tracking;

class EloquentTrackingRepository implements TrackingRepositoryInterface
{
    public function findByCode(string $trackingCode): ?Tracking
    {
        return Tracking::where('tracking_code', $trackingCode)->first();
    }

    public function save(Tracking $tracking): Tracking
    {
        $tracking->save();
        return $tracking;
    }

    public function updateLastCheck(Tracking $tracking): Tracking
    {
        $tracking->last_checked_at = now();
        $tracking->save();
        return $tracking;
    }
}
