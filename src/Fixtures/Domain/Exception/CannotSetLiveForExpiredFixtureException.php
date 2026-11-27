<?php

declare(strict_types=1);

namespace Fantasy\Fixtures\Domain\Exception;

final class CannotSetLiveForExpiredFixtureException extends \DomainException
{
    public static function forDate(\DateTimeImmutable $matchDate): self
    {
        return new self(sprintf(
            'Cannot set status to LIVE because the 90-minute match window for %s has already passed.',
            $matchDate->format('Y-m-d H:i:s'),
        ));
    }
}
