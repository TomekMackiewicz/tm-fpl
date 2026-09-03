<?php

declare(strict_types=1);

namespace Fantasy\Players\Domain\Specification;

use Fantasy\Players\Domain\Aggregate\Player;

final readonly class PlayerNameNotEmptySpecification implements RegisterPlayerSpecificationInterface
{
    public function isSatisfiedBy(Player $player): bool
    {
        $cleanFirstName = trim($player->getName()->firstName());
        $cleanLastName = trim($player->getName()->lastName());
        $displayName = $player->getName()->toDisplay();
        $cleanDisplayName = $displayName ? trim($displayName) : sprintf('%s. %s', mb_substr($cleanFirstName, 0, 1), $cleanLastName);

        return 
            !empty(trim($cleanFirstName)) &&
            !empty(trim($cleanLastName)) &&
            !empty($cleanDisplayName);
    }
}
