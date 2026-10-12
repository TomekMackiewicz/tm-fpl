<?php

declare(strict_types=1);

namespace Fantasy\Players\Domain\Specification;

use Fantasy\Players\Domain\Aggregate\Player;
use Fantasy\Players\Domain\Exception\ChanceOfPlayingOutOfAllowedPercentagesException;
use Fantasy\Players\Domain\ValueObject\ChanceOfPlaying;

final readonly class ChanceOfPlayingWithinAllowedPercentagesSpecification implements RegisterPlayerSpecificationInterface, EditPlayerSpecificationInterface
{
    /**
     * @throws ChanceOfPlayingOutOfAllowedPercentagesException
     */
    public function isSatisfiedBy(Player $player): bool
    {
        if (null === ChanceOfPlaying::tryFrom($player->getAvailabilityStatus()->chance())) {
            throw ChanceOfPlayingOutOfAllowedPercentagesException::outOfAllowedPercentages();
        }

        return true;
    }
}
