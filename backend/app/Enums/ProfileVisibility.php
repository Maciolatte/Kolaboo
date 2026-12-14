<?php

namespace App\Enums;

enum ProfileVisibility: string
{
    case Public = 'public';
    case Private = 'private';

    public function label(): string
    {
        return match ($this) {
            self::Public => 'Publik',
            self::Private => 'Privat',
        };
    }

    public function isPublic(): bool
    {
        return $this === self::Public;
    }
}
