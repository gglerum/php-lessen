<?php

declare(strict_types=1);

namespace Shop\Domain;

enum OrderStatus: string
{
    case Created = 'created';
    case Paid = 'paid';
    case Cancelled = 'cancelled';
}
