<?php

declare(strict_types=1);

namespace App\Patterns\Creational\FactoryMethod\Examples\Orders;

use App\Patterns\Creational\FactoryMethod\Contracts\ReplenishmentOrder;

final class LocalReplenishmentOrder implements ReplenishmentOrder
{
    /** @var array<int, array{sku: string, quantity: int}> */
    private array $items;

    /**
     * @param array<int, array{sku: string, quantity: int}> $items
     */
    public function __construct(array $items)
    {
        $this->items = $items;
    }

    public function getProviderCode(): string
    {
        return 'LOCAL';
    }

    public function getItems(): array
    {
        return $this->items;
    }

    public function toPayload(): array
    {
        return [
            'proveedor' => $this->getProviderCode(),
            'productos' => $this->items,
            'formato' => 'local-v1',
        ];
    }
}
