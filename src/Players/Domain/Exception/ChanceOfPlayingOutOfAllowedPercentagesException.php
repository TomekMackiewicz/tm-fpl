<?php

declare(strict_types=1);

namespace Fantasy\Players\Domain\Exception;

final class ChanceOfPlayingOutOfAllowedPercentagesException extends \DomainException
{
    public static function outOfAllowedPercentages(): self
    {
        return new self('invalid_chance_of_playing');
    }
}
