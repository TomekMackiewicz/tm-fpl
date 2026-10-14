<?php

declare(strict_types=1);

namespace Fantasy\Players\Domain\Exception;

use Fantasy\Players\Domain\ValueObject\PlayerName;

final class DuplicatePlayerException extends \DomainException
{
    public static function forPlayer(PlayerName $name, ?string $clubId): self
    {
        return new self(sprintf(
            'player.registration.error. Player "%s" already registered in club with ID "%s".',
            $name->toFull(),
            $clubId,
        ));
    }
}
