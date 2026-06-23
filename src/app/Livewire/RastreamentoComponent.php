<?php

namespace App\Livewire;

use App\Domains\Carrier\Exceptions\CarrierException;
use App\Domains\Carrier\Services\TrackingService;
use Livewire\Component;

class RastreamentoComponent extends Component
{
    public string $trackingCode = '';

    public ?array $result = null;

    public ?string $error = null;

    public bool $loading = false;

    public function track(TrackingService $service): void
    {
        $this->validate([
            'trackingCode' => 'required|string|max:20',
        ]);

        $this->result = null;
        $this->error = null;
        $this->loading = true;

        try {
            $dto = $service->track($this->trackingCode);

            $this->result = [
                'tracking_code' => $dto->trackingCode,
                'carrier' => $dto->carrier,
                'status' => $dto->status,
                'original_status' => $dto->originalStatus,
                'location' => $dto->location,
                'city' => $dto->city,
                'state' => $dto->state,
                'country' => $dto->country,
                'last_update' => $dto->lastUpdate?->format('d/m/Y H:i:s'),
                'estimated_delivery' => $dto->estimatedDelivery?->format('d/m/Y H:i:s'),
                'delivered' => $dto->delivered,
                'events' => $dto->events,
            ];
        } catch (CarrierException $e) {
            $this->error = $e->getMessage();
        } catch (\Exception $e) {
            $this->error = 'Erro inesperado: ' . $e->getMessage();
        } finally {
            $this->loading = false;
        }
    }

    public function render()
    {
        return view('livewire.rastreamento-component');
    }
}
