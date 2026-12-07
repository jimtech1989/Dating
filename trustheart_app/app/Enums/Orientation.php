<?php

namespace App\Enums;

enum Orientation: string
{
    case Straight = 'straight';
    case Gay = 'gay';
    case Lesbian = 'lesbian';
    case Bi = 'bi';
    case Pan = 'pan';
    case Queer = 'queer';
    case Asexual = 'asexual';
    case Other = 'other';

    public function label(): string
    {
        return match ($this) {
            self::Straight => 'Straight',
            self::Gay => 'Gay',
            self::Lesbian => 'Lesbian',
            self::Bi => 'Bisexual',
            self::Pan => 'Pansexual',
            self::Queer => 'Queer',
            self::Asexual => 'Asexual',
            self::Other => 'Other',
        };
    }

    /** @return array<string, string> */
    public static function options(): array
    {
        return array_column(self::cases(), 'label', 'value');
    }
}
