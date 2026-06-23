<?php

namespace App\Domains\Carrier\Services;

use App\Domains\Carrier\Contracts\CarrierAdapterInterface;
use App\Domains\Carrier\Contracts\TrackingRepositoryInterface;
use App\Domains\Carrier\DataTransferObjects\TrackingStatusDTO;
use App\Domains\Carrier\Exceptions\CarrierException;
use App\Models\Tracking;
use App\Models\User;
use App\Notifications\TrackingStatusChanged;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Notification;

class TrackingService
{
    public function __construct(
        private readonly CarrierAdapterInterface $adapter,
        private readonly TrackingRepositoryInterface $repository,
    ) {}

    public function track(string $trackingCode): TrackingStatusDTO
    {
        if (!$this->adapter->supports($trackingCode)) {
            throw CarrierException::notFound($trackingCode);
        }

        $dto = $this->adapter->track($trackingCode);

        $this->persistResult($trackingCode, $dto);

        return $dto;
    }

    private function persistResult(string $trackingCode, TrackingStatusDTO $dto): void
    {
        $existing = $this->repository->findByCode($trackingCode);
        $oldStatus = $existing?->status;

        $tracking = $existing ?? new Tracking();

        $tracking->fill([
            'tracking_code' => $trackingCode,
            'carrier' => $dto->carrier ?? 'unknown',
            'status' => $dto->status,
            'original_status' => $dto->originalStatus,
            'location' => $dto->location,
            'city' => $dto->city,
            'state' => $dto->state,
            'country' => $dto->country,
            'last_update' => $dto->lastUpdate,
            'estimated_delivery' => $dto->estimatedDelivery,
            'delivered' => $dto->delivered,
            'last_response' => $dto->events,
            'last_checked_at' => now(),
        ]);

        $this->repository->save($tracking);

        if ($oldStatus !== null && $oldStatus !== $dto->status) {
            $this->notifyStatusChange($tracking, $oldStatus);
        }
    }

    private function notifyStatusChange(Tracking $tracking, string $oldStatus): void
    {
        $notification = new TrackingStatusChanged($tracking, $oldStatus);

        $users = User::all();
        Notification::send($users, $notification);

        $webhooks = \App\Models\Webhook::all();
        foreach ($webhooks as $webhook) {
            Http::timeout(5)->post($webhook->url, [
                'event' => 'tracking.status_changed',
                'tracking_code' => $tracking->tracking_code,
                'old_status' => $oldStatus,
                'new_status' => $tracking->status,
            ]);
        }
    }
}
