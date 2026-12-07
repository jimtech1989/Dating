<?php

namespace App\Enums;

enum PackageType: string
{
    case Credits = 'credits';
    case DayPass = 'day_pass';
    case WeekPass = 'week_pass';
    case MonthPass = 'month_pass';
    case Subscription = 'subscription';
    case Boost = 'boost';
    case Coins = 'coins';
    case WhoLikedYou = 'who_liked_you';

    public function label(): string
    {
        return match ($this) {
            self::Credits => 'Chat credits',
            self::DayPass => '7-day unlimited chat pass',
            self::WeekPass => 'Weekly pass',
            self::MonthPass => 'Monthly pass',
            self::Subscription => 'Premium subscription',
            self::Boost => 'Profile boost',
            self::Coins => 'Virtual coins',
            self::WhoLikedYou => 'See who liked you',
        };
    }
}
