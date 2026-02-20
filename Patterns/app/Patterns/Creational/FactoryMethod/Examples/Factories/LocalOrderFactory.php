<?php

declare(strict_types=1);

namespace App\Patterns\Creational\FactoryMethod\Examples\Factories;

use App\Patterns\Creational\FactoryMethod\Contracts\ReplenishmentOrder;
use App\Patterns\Creational\FactoryMethod\Contracts\ReplenishmentOrderFactory;
use App\Patterns\Creational\FactoryMethod\Examples\Orders\LocalReplenishmentOrder;

final class LocalOrderFactory implements ReplenishmentOrderFactory
{
    public function create(array $items): ReplenishmentOrder
    {
        return new LocalReplenishmentOrder($items);
    }
}
