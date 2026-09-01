<?php

declare(strict_types=1);

namespace Fpl\Players\Domain\Event;

use Fpl\Players\Domain\ValueObject\Price;
use Fpl\SharedKernel\Domain\Event\DomainEventInterface;
use Symfony\Component\Uid\Uuid;

final readonly class PlayerPriceChanged implements DomainEventInterface
{
    public function __construct(
        public Uuid $playerId,
        public Price $oldPrice,
        public Price $newPrice,
    ) {
    }
}
