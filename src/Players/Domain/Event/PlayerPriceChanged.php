<?php

declare(strict_types=1);

namespace Fantasy\Players\Domain\Event;

use Fantasy\Players\Domain\ValueObject\Price;
use Fantasy\SharedKernel\Domain\Event\DomainEventInterface;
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
