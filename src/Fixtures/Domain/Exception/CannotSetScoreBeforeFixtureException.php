<?php

declare(strict_types=1);

namespace Fantasy\Fixtures\Domain\Exception;

final class CannotSetScoreBeforeFixtureException extends \DomainException
{
    public static function forDate(\DateTimeImmutable $matchDate): self
    {
        return new self(sprintf(
            'Cannot set score before fixture: (%s).',
            $matchDate->format('Y-m-d H:i:s'),
        ));
    }
}
