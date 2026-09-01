<?php

declare(strict_types=1);

namespace Fpl\Players\Domain\Specification;

use Fpl\Players\Domain\ValueObject\PlayerName;

interface PlayerIsUniqueSpecificationInterface
{
    public function isSatisfiedBy(PlayerName $name, string $clubId): bool;
}
