<?php

declare(strict_types=1);

namespace Fantasy\Admin\Application\Command\DeletePlayer;

final readonly class DeletePlayerCommand
{
    public function __construct(
        public string $id,
    ) {
    }
}
