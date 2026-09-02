<?php

declare(strict_types=1);

namespace Fpl\Players\Domain\Event;

use Fpl\SharedKernel\Domain\Event\DomainEventInterface;
use Symfony\Component\Uid\Uuid;

final readonly class PlayerAvailabilityChanged implements DomainEventInterface
{
    public function __construct(
        public Uuid $playerId,
        public string $statusType,
        public int $statusChance,
    ) {
    }
}
