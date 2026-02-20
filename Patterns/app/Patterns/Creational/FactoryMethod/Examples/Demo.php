<?php

declare(strict_types=1);

namespace App\Patterns\Creational\FactoryMethod\Examples;

use App\Patterns\Creational\FactoryMethod\Examples\Factories\AcmeOrderFactory;
use App\Patterns\Creational\FactoryMethod\Examples\Factories\LocalOrderFactory;
use App\Patterns\Creational\FactoryMethod\Examples\Services\ReplenishmentService;

$items = [
    ['sku' => 'ARROZ-001', 'quantity' => 50],
    ['sku' => 'LECHE-002', 'quantity' => 30],
];

$acmeService = new ReplenishmentService(new AcmeOrderFactory());
$localService = new ReplenishmentService(new LocalOrderFactory());

$acmePayload = $acmeService->createOrderPayload($items);
$localPayload = $localService->createOrderPayload($items);