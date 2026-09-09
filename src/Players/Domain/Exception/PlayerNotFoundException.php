<?php

declare(strict_types=1);

namespace Fantasy\Players\Domain\Exception;

use Symfony\Component\Uid\Uuid;

final class PlayerNotFoundException extends \DomainException
{
    public static function forId(Uuid $id): self
    {
        return new self(sprintf('Player with id "%s" not found.', $id->toRfc4122()));
    }
}
