<?php

namespace App\Enums;

enum MemberStatus: string
{
    case Active = 'active';
    case Left = 'left';

    public function label(): string
    {
        return match ($this) {
            self::Active => 'Aktif',
            self::Left => 'Keluar',
        };
    }
}
