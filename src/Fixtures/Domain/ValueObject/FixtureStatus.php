<?php

declare(strict_types=1);

namespace Fantasy\Fixtures\Domain\ValueObject;

enum FixtureStatus: string
{
    case SCHEDULED = 'scheduled';
    case LIVE = 'live';
    case FINISHED = 'finished';
    case POSTPONED = 'postponed';

    public function label(): string
    {
        return match ($this) {
            self::SCHEDULED => 'scheduled',
            self::LIVE => 'live',
            self::FINISHED => 'finished',
            self::POSTPONED => 'postponed',
        };
    }
}
