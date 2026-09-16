<?php

declare(strict_types=1);

namespace Fantasy\Players\Application\Command\ChangePlayerPosition;

use Symfony\Component\Uid\Uuid;

final readonly class ChangePlayerPositionCommand
{
    public function __construct(
        public Uuid $playerId,
        public string $newPosition,
    ) {
    }
}
