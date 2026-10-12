<?php

declare(strict_types=1);

namespace Fantasy\Players\Domain\Specification;

use Fantasy\Players\Domain\Aggregate\Player;
use Fantasy\Players\Domain\Exception\InvalidStatusTypeException;
use Fantasy\Players\Domain\ValueObject\StatusType;

final readonly class StatusTypeSpecification implements RegisterPlayerSpecificationInterface, EditPlayerSpecificationInterface
{
    /**
     * @throws InvalidStatusTypeException
     */
    public function isSatisfiedBy(Player $player): bool
    {
        if (null === StatusType::tryFrom($player->getAvailabilityStatus()->type())) {
            throw InvalidStatusTypeException::invalidStatus();
        }

        return true;
    }
}
