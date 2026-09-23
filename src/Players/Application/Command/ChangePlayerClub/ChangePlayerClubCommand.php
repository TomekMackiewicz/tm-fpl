<?php

declare(strict_types=1);

namespace Fantasy\Players\Application\Command\ChangePlayerClub;

use Symfony\Component\Uid\Uuid;

final readonly class ChangePlayerClubCommand
{
    public function __construct(
        public Uuid $playerId,
        public Uuid $newClub,
    ) {
    }
}
