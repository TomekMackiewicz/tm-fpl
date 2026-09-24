<?php

declare(strict_types=1);

namespace Fantasy\Players\Application\Command\DeletePlayer;

use Symfony\Component\Uid\Uuid;

final readonly class DeletePlayerCommand
{
    public function __construct(
        public Uuid $playerId,
    ) {
    }
}
