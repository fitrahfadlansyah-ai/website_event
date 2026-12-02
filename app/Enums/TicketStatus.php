<?php

namespace App\Enums;

enum TicketStatus: string
{
    case Active = 'active';
    case CheckedIn = 'checked_in';
    case Revoked = 'revoked';

    public function label(): string
    {
        return match ($this) {
            self::Active => 'Aktif',
            self::CheckedIn => 'Sudah check-in',
            self::Revoked => 'Dicabut',
        };
    }
}
