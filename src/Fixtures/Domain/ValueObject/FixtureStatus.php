<?php

declare(strict_types=1);

namespace Fantasy\Fixtures\Domain\ValueObject;

enum FixtureStatus: string
{
    case SCHEDULED = 'scheduled';
    case LIVE = 'live';
    case FINISHED = 'finished';
    case POSTPONED = 'postponed';
}
