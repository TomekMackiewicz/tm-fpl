<?php

declare(strict_types=1);

namespace Fantasy\Players\Application\Command\UpdatePlayerPrice;

use Symfony\Component\Uid\Uuid;

final readonly class UpdatePlayerPriceCommand
{
    public function __construct(
        public Uuid $playerId,
        public float $newPrice,
    ) {
    }
}
