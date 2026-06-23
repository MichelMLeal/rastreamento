<?php

namespace Tests\Unit\Domains\Carrier;

use Tests\TestCase;

class CarrierExceptionTest extends TestCase
{
    public function test_notFound(): void
    {
        $e = \App\Domains\Carrier\Exceptions\CarrierException::notFound('AA123');
        $this->assertStringContainsString('AA123', $e->getMessage());
        $this->assertStringContainsString('not found', strtolower($e->getMessage()));
    }

    public function test_apiError(): void
    {
        $e = \App\Domains\Carrier\Exceptions\CarrierException::apiError('timeout');
        $this->assertStringContainsString('timeout', $e->getMessage());
        $this->assertStringContainsString('API error', $e->getMessage());
    }

    public function test_rateLimited(): void
    {
        $e = \App\Domains\Carrier\Exceptions\CarrierException::rateLimited();
        $this->assertStringContainsString('Rate limit', $e->getMessage());
    }
}
