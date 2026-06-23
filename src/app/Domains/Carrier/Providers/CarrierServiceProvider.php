<?php

namespace App\Domains\Carrier\Providers;

use App\Domains\Carrier\Adapters\PacoteVicioAdapter;
use App\Domains\Carrier\Contracts\CarrierAdapterInterface;
use App\Domains\Carrier\Contracts\TrackingRepositoryInterface;
use App\Domains\Carrier\Repositories\EloquentTrackingRepository;
use Illuminate\Support\ServiceProvider;

class CarrierServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(CarrierAdapterInterface::class, function () {
            return new PacoteVicioAdapter(
                apiKey: config('services.pacote_vicio.api_key'),
            );
        });

        $this->app->singleton(TrackingRepositoryInterface::class, EloquentTrackingRepository::class);
    }

    public function boot(): void
    {
        //
    }
}
