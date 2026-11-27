<?php

declare(strict_types=1);

namespace Fantasy\Fixtures\Domain\Exception;

final class CannotPlayAgainstSelfException extends \DomainException
{
    public static function cannotPlayAgainstSelf(): self
    {
        return new self('fixture.cannot_play_against_self');
    }
}
