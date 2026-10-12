<?php

declare(strict_types=1);

namespace Fantasy\Players\Domain\Specification;

use Fantasy\Players\Domain\Aggregate\Player;
use Symfony\Component\DependencyInjection\Attribute\AutoconfigureTag;

#[AutoconfigureTag('fantasy.edit_player_specification')]
interface EditPlayerSpecificationInterface
{
    public function isSatisfiedBy(Player $player): bool;
}
