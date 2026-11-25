<?php

declare(strict_types=1);

namespace Shop\Contracts;

use Shop\Domain\PaymentResult;

interface PaymentGateway
{
    public function charge(string $customer, int $amountInCents): PaymentResult;
}
