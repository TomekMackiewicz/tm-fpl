<?php

declare(strict_types=1);

namespace Fantasy\Players\Domain\Specification;

use Fantasy\Players\Domain\Aggregate\Player;
use Fantasy\Players\Domain\ValueObject\ChanceOfPlaying;

final readonly class ChanceOfPlayingWithinAllowedPercentagesSpecification implements RegisterPlayerSpecificationInterface
{
    public function isSatisfiedBy(Player $player): bool
    {
        return null !== ChanceOfPlaying::tryFrom($player->getAvailabilityStatus()->chance());
    }
}
