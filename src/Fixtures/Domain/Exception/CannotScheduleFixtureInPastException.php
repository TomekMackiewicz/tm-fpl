<?php

declare(strict_types=1);

namespace Fantasy\Fixtures\Domain\Exception;

final class CannotScheduleFixtureInPastException extends \DomainException
{
    public static function forDate(\DateTimeImmutable $matchDate): self
    {
        return new self(sprintf(
            'Cannot set status to SCHEDULED for a fixture in the past (%s).',
            $matchDate->format('Y-m-d H:i:s'),
        ));
    }
}
