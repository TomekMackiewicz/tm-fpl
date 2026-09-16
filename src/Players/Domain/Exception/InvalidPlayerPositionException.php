<?php

declare(strict_types=1);

namespace Fantasy\Players\Domain\Exception;

final class InvalidPlayerPositionException extends \DomainException
{
    public static function invalidPosition(): self
    {
        return new self('invalid_player_position');
    }
}
