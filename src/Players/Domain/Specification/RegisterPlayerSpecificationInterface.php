<?php

declare(strict_types=1);

namespace Fantasy\Players\Domain\Specification;

use Fantasy\Players\Domain\Aggregate\Player;
use Symfony\Component\DependencyInjection\Attribute\AutoconfigureTag;

#[AutoconfigureTag('fantasy.register_player_specification')]
interface RegisterPlayerSpecificationInterface
{
    public function isSatisfiedBy(Player $player): bool;
}
