<?php

declare(strict_types=1);

namespace Fantasy\Players\Domain\Specification;

use Fantasy\Players\Domain\Aggregate\Player;
use Fantasy\Players\Domain\Exception\PlayerPriceOutOfRangeException;
use Fantasy\Players\Domain\ValueObject\PriceRange;

final readonly class PriceRangeSpecification implements RegisterPlayerSpecificationInterface
{
    public function isSatisfiedBy(Player $player): bool
    {
        if (
            $player->getPrice()->inTenths() < PriceRange::MIN->value
            || $player->getPrice()->inTenths() > PriceRange::MAX->value
        ) {
            throw new PlayerPriceOutOfRangeException('player.registration.price_out_of_range');
        }

        return true;
    }
}
