<?php

declare(strict_types=1);

namespace Fantasy\Fixtures\Application\Command\EditClub;

use Symfony\Component\Uid\Uuid;

final readonly class EditClubCommand
{
    public function __construct(
        public Uuid $id,
        public string $fullName,
        public string $shortName,
    ) {
    }
}
