<?php

declare(strict_types=1);

namespace Shop\Domain;

enum Category: string
{
    case Books = 'books';
    case Games = 'games';
    case Clothing = 'clothing';

    public function label(): string
    {
        return match ($this) {
            self::Books => 'Boeken',
            self::Games => 'Spellen',
            self::Clothing => 'Kleding',
        };
    }
}
