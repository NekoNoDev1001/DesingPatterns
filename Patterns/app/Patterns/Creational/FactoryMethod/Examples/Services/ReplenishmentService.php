<?php

declare(strict_types=1);

namespace App\Patterns\Creational\FactoryMethod\Examples\Services;

use App\Patterns\Creational\FactoryMethod\Contracts\ReplenishmentOrderFactory;

final class ReplenishmentService
{
    private ReplenishmentOrderFactory $factory;

    public function __construct(ReplenishmentOrderFactory $factory)
    {
        $this->factory = $factory;
    }

    /**
     * @param array<int, array{sku: string, quantity: int}> $items
     * @return array<string, mixed>
     */
    public function createOrderPayload(array $items): array
    {
        $order = $this->factory->create($items);

        return $order->toPayload();
    }
}
