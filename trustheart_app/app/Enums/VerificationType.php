<?php

namespace App\Enums;

enum VerificationType: string
{
    case Email = 'email';
    case Phone = 'phone';
    case Face = 'face';
    case Id = 'id';
    case Video = 'video';

    public function label(): string
    {
        return match ($this) {
            self::Email => 'Email verified',
            self::Phone => 'Phone verified',
            self::Face => 'Face liveness verified',
            self::Id => 'ID verified',
            self::Video => 'Video call verified',
        };
    }

    public function badgeCopy(): string
    {
        return match ($this) {
            self::Email => 'Email ✓',
            self::Phone => 'Phone ✓',
            self::Face => 'Face Liveness ✓',
            self::Id => 'ID ✓',
            self::Video => 'Video Call ✓',
        };
    }

    /** @return array<string, string> */
    public static function options(): array
    {
        return array_column(self::cases(), 'label', 'value');
    }
}
