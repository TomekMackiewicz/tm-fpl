<?php

declare(strict_types=1);

namespace Fantasy\Players\Domain\Exception;

final class PlayerNameEmptyException extends \DomainException
{
    public static function playerNameEmpty(): self
    {
        return new self('player.registration.empty_name');
    }
}
