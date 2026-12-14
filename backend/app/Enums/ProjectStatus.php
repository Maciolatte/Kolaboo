<?php

namespace App\Enums;

enum ProjectStatus: string
{
    case Draft = 'draft';
    case Open = 'open';
    case InProgress = 'in_progress';
    case Completed = 'completed';
    case Archived = 'archived';

    public function label(): string
    {
        return match ($this) {
            self::Draft => 'Draf',
            self::Open => 'Terbuka',
            self::InProgress => 'Berjalan',
            self::Completed => 'Selesai',
            self::Archived => 'Diarsipkan',
        };
    }

    public function isOpenForApplications(): bool
    {
        return $this === self::Open;
    }
}
