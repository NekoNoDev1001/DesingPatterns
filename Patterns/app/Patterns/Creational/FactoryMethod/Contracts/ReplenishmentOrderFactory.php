<?php

declare(strict_types=1);

namespace App\Patterns\Creational\FactoryMethod\Contracts;

interface ReplenishmentOrderFactory
{
    /**
     * @param array<int, array{sku: string, quantity: int}> $items
     */
    public function create(array $items): ReplenishmentOrder;
}
