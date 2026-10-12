<?php

declare(strict_types=1);

namespace Fantasy\Players\Domain\Specification;

use Fantasy\Players\Domain\Aggregate\Player;
use Fantasy\Players\Domain\Exception\PlayerNameEmptyException;

final readonly class PlayerNameNotEmptySpecification implements RegisterPlayerSpecificationInterface, EditPlayerSpecificationInterface
{
    /**
     * @throws PlayerNameEmptyException
     */
    public function isSatisfiedBy(Player $player): bool
    {
        $cleanFirstName = trim($player->getName()->firstName());
        $cleanLastName = trim($player->getName()->lastName());
        $displayName = $player->getName()->toDisplay();
        $cleanDisplayName = $displayName ? trim($displayName) : sprintf('%s. %s', mb_substr($cleanFirstName, 0, 1), $cleanLastName);

        if (empty(trim($cleanFirstName)) || empty(trim($cleanLastName)) || empty(trim($cleanDisplayName))) {
            throw PlayerNameEmptyException::playerNameEmpty();
        }

        return true;
    }
}
