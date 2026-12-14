<?php

namespace App\Enums;

enum WorkMode: string
{
    case Online = 'online';
    case Onsite = 'onsite';
    case Hybrid = 'hybrid';

    public function label(): string
    {
        return match ($this) {
            self::Online => 'Online',
            self::Onsite => 'Onsite',
            self::Hybrid => 'Hybrid',
        };
    }
}
