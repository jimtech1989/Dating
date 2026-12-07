<?php

namespace App\Enums;

enum Gender: string
{
    case Man = 'man';
    case Woman = 'woman';
    case NonBinary = 'non-binary';
    case Custom = 'custom';

    public function label(): string
    {
        return match ($this) {
            self::Man => 'Man',
            self::Woman => 'Woman',
            self::NonBinary => 'Non-binary',
            self::Custom => 'Custom',
        };
    }

    /** @return array<string, string> */
    public static function options(): array
    {
        return array_column(self::cases(), 'label', 'value');
    }
}
