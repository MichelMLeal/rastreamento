<?php

namespace App\Domains\Carrier\Exceptions;

use Exception;

class CarrierException extends Exception
{
    public static function notFound(string $trackingCode): self
    {
        return new self("Tracking code {$trackingCode} not found or invalid.");
    }

    public static function apiError(string $message): self
    {
        return new self("Carrier API error: {$message}");
    }

    public static function rateLimited(): self
    {
        return new self('Rate limit exceeded for carrier API.');
    }
}
