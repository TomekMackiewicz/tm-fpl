<?php

declare(strict_types=1);

namespace Fantasy\Admin\Application\Command\EditPlayer;

use Fantasy\Admin\Domain\Dto\AdminPlayerDto;

final readonly class EditPlayerCommand
{
    public function __construct(
        public AdminPlayerDto $playerData,
    ) {
    }
}
