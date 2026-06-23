<?php

namespace App\Models;

use App\Domains\Carrier\Enums\TrackingEventType;
use Illuminate\Database\Eloquent\Model;

class Tracking extends Model
{
    protected $fillable = [
        'tracking_code',
        'carrier',
        'status',
        'original_status',
        'location',
        'city',
        'state',
        'country',
        'last_update',
        'estimated_delivery',
        'delivered',
        'last_response',
        'last_checked_at',
    ];

    protected function casts(): array
    {
        return [
            'delivered' => 'boolean',
            'last_response' => 'array',
            'last_update' => 'datetime',
            'estimated_delivery' => 'datetime',
            'last_checked_at' => 'datetime',
        ];
    }

    public function eventType(): TrackingEventType
    {
        return TrackingEventType::tryFrom($this->status) ?? TrackingEventType::UNKNOWN;
    }
}
