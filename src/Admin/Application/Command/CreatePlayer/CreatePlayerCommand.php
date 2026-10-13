<?php

declare(strict_types=1);

namespace Fantasy\Admin\Application\Command\CreatePlayer;

use Fantasy\Admin\Domain\Dto\AdminPlayerDto;

final readonly class CreatePlayerCommand
{
    public function __construct(
        public AdminPlayerDto $playerData,
    ) {
    }
}
