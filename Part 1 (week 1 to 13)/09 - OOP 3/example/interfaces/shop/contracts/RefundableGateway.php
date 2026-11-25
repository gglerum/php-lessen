<?php

declare(strict_types=1);

namespace Shop\Contracts;

// Niet elke betaalprovider kan terugbetalen, daarom is dit een aparte interface
interface RefundableGateway extends PaymentGateway
{
    public function refund(string $customer, int $amountInCents): bool;
}
