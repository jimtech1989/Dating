<?php

namespace App\Enums;

enum ReportStatus: string
{
    case Open = 'open';
    case Triaged = 'triaged';
    case Investigating = 'investigating';
    case Resolved = 'resolved';
    case Dismissed = 'dismissed';
    case Escalated = 'escalated';

    public function label(): string
    {
        return match ($this) {
            self::Open => 'Open',
            self::Triaged => 'Triaged',
            self::Investigating => 'Investigating',
            self::Resolved => 'Resolved',
            self::Dismissed => 'Dismissed',
            self::Escalated => 'Escalated',
        };
    }
}
