<?php

declare(strict_types=1);

// Autoloading komt later. Voor nu laden we alle bestanden van de winkel met de hand.
// De volgorde maakt uit: eerst de types, dan de interfaces, dan de rest.
$files = [
    'domain/Category', 'domain/PaymentResult', 'domain/OrderStatus', 'domain/Product', 'domain/Order',
    'contracts/ProductCatalog', 'contracts/Inventory', 'contracts/PaymentGateway',
    'contracts/RefundableGateway', 'contracts/OrderRepository', 'contracts/Notifier',
    'internal/InMemoryCatalog', 'internal/InMemoryInventory', 'internal/StubGateway',
    'internal/InMemoryOrderRepository', 'Blackbox',
];

foreach ($files as $file) {
    require_once __DIR__ . '/' . $file . '.php';
}
