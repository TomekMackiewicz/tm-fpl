<?php

declare(strict_types=1);

namespace Fantasy\Fixtures\Application\Command\DeleteClub;

use Symfony\Component\Uid\Uuid;

final readonly class DeleteClubCommand
{
    public function __construct(
        public Uuid $clubId,
    ) {
    }
}
