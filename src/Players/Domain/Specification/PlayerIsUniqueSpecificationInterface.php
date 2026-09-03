<?php

declare(strict_types=1);

namespace Fantasy\Players\Domain\Specification;

use Fantasy\Players\Domain\ValueObject\PlayerName;

interface PlayerIsUniqueSpecificationInterface
{
    public function isSatisfiedBy(PlayerName $name, string $clubId): bool;
}
