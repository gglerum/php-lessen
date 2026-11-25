<?php

declare(strict_types=1);

namespace Shop\Domain;

enum PaymentResult
{
    case Approved;
    case Declined;
    // De betaalprovider is niet bereikbaar: er is dus niets afgeschreven
    case Unavailable;
}
