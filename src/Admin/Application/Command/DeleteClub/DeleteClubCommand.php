<?php

declare(strict_types=1);

namespace Fantasy\Admin\Application\Command\DeleteClub;

final readonly class DeleteClubCommand
{
    public function __construct(
        public string $id,
    ) {
    }
}
