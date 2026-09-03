<?php

declare(strict_types=1);

namespace Fantasy\Players\Domain\Exception;

use Symfony\Component\Uid\Uuid;

final class PlayerNotFoundException extends \DomainException
{
    public static function forId(Uuid $id): self
    {
        return new self(sprintf('Piłkarz o identyfikatorze "%s" nie został znaleziony.', $id->toRfc4122()));
    }
}
