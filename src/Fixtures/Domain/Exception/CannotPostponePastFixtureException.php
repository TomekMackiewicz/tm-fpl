<?php

declare(strict_types=1);

namespace Fantasy\Fixtures\Domain\Exception;

final class CannotPostponePastFixtureException extends \DomainException
{
    public static function forDate(\DateTimeImmutable $matchDate): self
    {
        return new self(sprintf(
            'Cannot postpone a fixture whose scheduled date (%s) is already in the past.',
            $matchDate->format('Y-m-d H:i:s'),
        ));
    }
}
