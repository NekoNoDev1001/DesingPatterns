<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Patterns\Creational\FactoryMethod\Examples\Factories\AcmeOrderFactory;
use App\Patterns\Creational\FactoryMethod\Examples\Factories\LocalOrderFactory;
use App\Patterns\Creational\FactoryMethod\Examples\Services\ReplenishmentService;
use Tests\TestCase;

final class FactoryMethodTest extends TestCase
{
    public function test_acme_factory_creates_acme_payload(): void
    {
        $items = [
            ['sku' => 'ARROZ-001', 'quantity' => 50],
            ['sku' => 'LECHE-002', 'quantity' => 30],
        ];

        $service = new ReplenishmentService(new AcmeOrderFactory());
        $payload = $service->createOrderPayload($items);

        $this->assertSame('ACME', $payload['provider']);
        $this->assertSame('acme-v1', $payload['format']);
        $this->assertSame($items, $payload['lines']);
    }

    public function test_local_factory_creates_local_payload(): void
    {
        $items = [
            ['sku' => 'ARROZ-001', 'quantity' => 50],
            ['sku' => 'LECHE-002', 'quantity' => 30],
        ];

        $service = new ReplenishmentService(new LocalOrderFactory());
        $payload = $service->createOrderPayload($items);

        $this->assertSame('LOCAL', $payload['proveedor']);
        $this->assertSame('local-v1', $payload['formato']);
        $this->assertSame($items, $payload['productos']);
    }
}
