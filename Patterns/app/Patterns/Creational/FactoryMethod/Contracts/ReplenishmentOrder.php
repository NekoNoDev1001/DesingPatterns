<?php

declare(strict_types=1);

namespace App\Patterns\Creational\FactoryMethod\Contracts;

interface ReplenishmentOrder
{
    public function getProviderCode(): string;

    /**
     * @return array<int, array{sku: string, quantity: int}>
     */
    public function getItems(): array;

    /**
     * @return array<string, mixed>
     */
    public function toPayload(): array;
}
