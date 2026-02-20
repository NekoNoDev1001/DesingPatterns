<?php

declare(strict_types=1);

namespace App\Patterns\Creational\FactoryMethod\Examples\Factories;

use App\Patterns\Creational\FactoryMethod\Contracts\ReplenishmentOrder;
use App\Patterns\Creational\FactoryMethod\Contracts\ReplenishmentOrderFactory;
use App\Patterns\Creational\FactoryMethod\Examples\Orders\AcmeReplenishmentOrder;

final class AcmeOrderFactory implements ReplenishmentOrderFactory
{
    public function create(array $items): ReplenishmentOrder
    {
        return new AcmeReplenishmentOrder($items);
    }
}
