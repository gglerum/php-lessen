<?php

declare(strict_types=1);

namespace Shop;

use Shop\Contracts\Inventory;
use Shop\Contracts\OrderRepository;
use Shop\Contracts\PaymentGateway;
use Shop\Contracts\ProductCatalog;
use Shop\Internal\InMemoryCatalog;
use Shop\Internal\InMemoryInventory;
use Shop\Internal\InMemoryOrderRepository;
use Shop\Internal\StubGateway;

// De "winkel" die een ander team heeft gebouwd. Aan de buitenkant zie je alleen interfaces:
// de return types hieronder zijn het enige wat je van de echte classes mag weten.
class Blackbox
{
    private ProductCatalog $catalog;
    private Inventory $inventory;
    private PaymentGateway $payments;
    private OrderRepository $orders;

    private function __construct()
    {
        $this->catalog = new InMemoryCatalog();
        $this->inventory = new InMemoryInventory();
        $this->payments = new StubGateway();
        $this->orders = new InMemoryOrderRepository();
    }

    public static function boot(): Blackbox
    {
        return new Blackbox();
    }

    public function catalog(): ProductCatalog
    {
        return $this->catalog;
    }

    public function inventory(): Inventory
    {
        return $this->inventory;
    }

    public function payments(): PaymentGateway
    {
        return $this->payments;
    }

    public function orders(): OrderRepository
    {
        return $this->orders;
    }
}
