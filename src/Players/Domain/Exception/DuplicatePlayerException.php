<?php

declare(strict_types=1);

namespace Fpl\Players\Domain\Exception;

use DomainException;
use Fpl\Players\Domain\ValueObject\PlayerName;
use Symfony\Component\Uid\Uuid;

final class DuplicatePlayerException extends DomainException
{
    public static function forPlayer(PlayerName $name, string $clubId): self
    {
        return new self(sprintf(
            'Piłkarz "%s" jest już zarejestrowany w klubie o ID "%s".',
            $name->toFull(),
            $clubId,
        ));
    }
}
