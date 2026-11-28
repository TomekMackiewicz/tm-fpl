<?php

declare(strict_types=1);

namespace Fantasy\Players\Domain\ValueObject;

enum StatusType: string
{
    case AVAILABLE = 'Available';
    case DOUBTFUL = 'Doubtful';
    case INJURED = 'Injured';
    case SUSPENDED = 'Suspended';
    case LEFT_LEAGUE = 'Left league';
    case LOANED_OUT = 'Loaned out';
    case LACK_OF_FITNESS = 'Lack of fitness';
    case INTERNATIONAL_DUTY = 'International duty';
    case PERSONAL_REASONS = 'Personal reasons';
    case DISCIPLINED = 'Disciplined';

    public static function tryFromName(string $name): ?self
    {
        foreach (self::cases() as $case) {
            if ($case->name === $name) {
                return $case;
            }
        }

        return null;
    }

    public function label(): string
    {
        return match ($this) {
            self::AVAILABLE => 'Available',
            self::DOUBTFUL => 'Doubtful',
            self::INJURED => 'Injured',
            self::SUSPENDED => 'Suspended',
            self::LEFT_LEAGUE => 'Left league',
            self::LOANED_OUT => 'Loaned out',
            self::LACK_OF_FITNESS => 'Lack of fitness',
            self::INTERNATIONAL_DUTY => 'International duty',
            self::PERSONAL_REASONS => 'Personal reasons',
            self::DISCIPLINED => 'Disciplined',
        };
    }
}
