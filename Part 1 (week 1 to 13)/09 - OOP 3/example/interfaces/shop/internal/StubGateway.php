<?php

declare(strict_types=1);

namespace Shop\Internal;

// BLACK BOX: je hoeft deze class niet te lezen en mag hem niet gebruiken.

use Shop\Contracts\RefundableGateway;
use Shop\Domain\PaymentResult;

class StubGateway implements RefundableGateway
{
    public function charge(string $customer, int $amountInCents): PaymentResult
    {
        if ($customer === 'offline') {
            return PaymentResult::Unavailable;
        }

        if ($customer === 'fraude' || $amountInCents > 100000) {
            return PaymentResult::Declined;
        }

        return PaymentResult::Approved;
    }

    public function refund(string $customer, int $amountInCents): bool
    {
        return $customer !== 'fraude';
    }
}
