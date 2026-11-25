<?php

declare(strict_types=1);

namespace Shop\Contracts;

interface Notifier
{
    public function send(string $customer, string $message): void;
}
