<?php

declare(strict_types=1);

namespace Fantasy\Players\Domain\Specification;

use Fantasy\Players\Domain\Aggregate\Player;

interface RegisterPlayerSpecificationChainInterface
{
    public function isSatisfiedBy(Player $player): bool;
}
