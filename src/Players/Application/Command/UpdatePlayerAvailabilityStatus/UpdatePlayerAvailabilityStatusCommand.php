<?php

declare(strict_types=1);

namespace Fantasy\Players\Application\Command\UpdatePlayerAvailabilityStatus;

use Symfony\Component\Uid\Uuid;

final readonly class UpdatePlayerAvailabilityStatusCommand
{
    public function __construct(
        public Uuid $playerId,
        public string $statusType,
        public int $chanceOfPlayingPercentage,
        public ?string $description = null,
    ) {
    }
}
