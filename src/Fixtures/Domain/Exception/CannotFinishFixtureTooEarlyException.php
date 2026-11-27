<?php

declare(strict_types=1);

namespace Fantasy\Fixtures\Domain\Exception;

final class CannotFinishFixtureTooEarlyException extends \DomainException
{
    public static function forDate(\DateTimeImmutable $matchDate): self
    {
        return new self(sprintf(
            'Cannot set status to FINISHED before 90 minutes have elapsed since kick-off (%s).',
            $matchDate->format('Y-m-d H:i:s'),
        ));
    }
}
