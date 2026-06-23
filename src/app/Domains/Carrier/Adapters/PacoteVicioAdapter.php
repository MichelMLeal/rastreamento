<?php

namespace App\Domains\Carrier\Adapters;

use App\Domains\Carrier\Contracts\CarrierAdapterInterface;
use App\Domains\Carrier\DataTransferObjects\TrackingStatusDTO;
use App\Domains\Carrier\Exceptions\CarrierException;
use Illuminate\Support\Facades\Http;

class PacoteVicioAdapter implements CarrierAdapterInterface
{
    private const BASE_URL = 'https://api.pacotevicio.dev';

    private const SUPPORTED_CARRIERS = [
        '/correios' => '/^[A-Z]{2}[0-9]{9}BR$/',
        '/aliexpress' => '/^[A-Z]{2}[0-9]{9}CN$/',
        '/shopee' => '/^SPX[0-9]+$/',
        '/jtexpress' => '/^JT[0-9]+$/',
        '/totalexpress' => '/^TE[0-9]+$/',
        '/anjun' => '/^AJ[0-9]+$/',
    ];

    public function __construct(
        private readonly string $apiKey,
    ) {}

    public function track(string $trackingCode): TrackingStatusDTO
    {
        $endpoint = $this->resolveEndpoint($trackingCode);

        try {
            $response = Http::withHeaders([
                'X-RapidAPI-Key' => $this->apiKey,
            ])->get(self::BASE_URL . $endpoint, [
                'tracking_code' => $trackingCode,
                'language' => 'pt-BR',
            ]);

            if ($response->failed()) {
                throw CarrierException::apiError(
                    "HTTP {$response->status()}: {$response->body()}"
                );
            }

            return $this->normalizeResponse($trackingCode, $response->json());
        } catch (CarrierException $e) {
            throw $e;
        } catch (\Exception $e) {
            throw CarrierException::apiError($e->getMessage());
        }
    }

    public function supports(string $trackingCode): bool
    {
        foreach (self::SUPPORTED_CARRIERS as $regex) {
            if (preg_match($regex, strtoupper($trackingCode))) {
                return true;
            }
        }
        return false;
    }

    private function resolveEndpoint(string $trackingCode): string
    {
        $code = strtoupper($trackingCode);

        foreach (self::SUPPORTED_CARRIERS as $endpoint => $regex) {
            if (preg_match($regex, $code)) {
                return $endpoint;
            }
        }

        return '/correios';
    }

    private function normalizeResponse(string $trackingCode, array $data): TrackingStatusDTO
    {
        $events = $data['events'] ?? $data['tracking_history'] ?? [];

        $lastEvent = !empty($events) ? end($events) : [];

        return TrackingStatusDTO::fromArray($trackingCode, [
            'status' => $lastEvent['status'] ?? $data['status'] ?? 'unknown',
            'location' => $lastEvent['location'] ?? null,
            'city' => $lastEvent['city'] ?? null,
            'state' => $lastEvent['state'] ?? null,
            'country' => $lastEvent['country'] ?? null,
            'original_status' => $lastEvent['original_status'] ?? null,
            'carrier' => $data['carrier'] ?? 'Correios',
            'last_update' => $lastEvent['date'] ?? $lastEvent['timestamp'] ?? null,
            'delivered' => ($data['delivered'] ?? $lastEvent['delivered'] ?? false) === true,
            'events' => $events,
        ]);
    }
}
