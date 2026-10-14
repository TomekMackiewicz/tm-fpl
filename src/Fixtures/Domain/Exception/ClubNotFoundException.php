<?php

declare(strict_types=1);

namespace Fantasy\Fixtures\Domain\Exception;

use Symfony\Component\Uid\Uuid;

final class ClubNotFoundException extends \DomainException
{
    public static function forId(Uuid $id): self
    {
        return new self(sprintf('Club with id "%s" not found.', $id->toRfc4122()));
    }
}
