<?php

namespace App\Enums;

enum Intent: string
{
    case LongTerm = 'long_term';
    case Marriage = 'marriage';
    case Friendship = 'friendship';
    case Casual = 'casual';
    case Networking = 'networking';
    case Undecided = 'undecided';

    public function label(): string
    {
        return match ($this) {
            self::LongTerm => 'Long-term relationship',
            self::Marriage => 'Marriage',
            self::Friendship => 'Friendship',
            self::Casual => 'Casual dating',
            self::Networking => 'Networking',
            self::Undecided => 'Seeing what happens',
        };
    }

    /** @return array<string, string> */
    public static function options(): array
    {
        return array_column(self::cases(), 'label', 'value');
    }
}
