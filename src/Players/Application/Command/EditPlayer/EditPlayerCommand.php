<?php

declare(strict_types=1);

namespace Fantasy\Players\Application\Command\EditPlayer;

use Fantasy\Players\Domain\ValueObject\AvailabilityStatus;
use Fantasy\Players\Domain\ValueObject\PlayerName;
use Fantasy\Players\Domain\ValueObject\Position;
use Fantasy\Players\Domain\ValueObject\Price;
use Symfony\Component\Uid\Uuid;

final readonly class EditPlayerCommand
{
    public function __construct(
        public Uuid $id,
        public PlayerName $name,
        public Position $position,
        public Price $price,
        public AvailabilityStatus $availabilityStatus,
        public ?Uuid $clubId = null,
    ) {
    }
}
