<?php

namespace App\Enums;

enum AttendeeSource: string
{
    case Manual = 'manual';
    case Import = 'import';

    public function label(): string
    {
        return match ($this) {
            self::Manual => 'Manual',
            self::Import => 'Import CSV',
        };
    }
}
