<?php

namespace App\Support;

final class CsvCell
{
    public static function safe(mixed $value): string
    {
        $value = (string) $value;

        if (preg_match('/^[\t\r\n]/', $value) || preg_match('/^\s*[=+\-@]/u', $value)) {
            return "'".$value;
        }

        return $value;
    }
}
