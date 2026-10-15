<?php

declare(strict_types=1);

namespace Fantasy\Fixtures\Application\Command\EditClub;

final readonly class EditClubCommand
{
    public function __construct(
        public string $id,
        public string $fullName,
        public string $shortName,
    ) {
    }
}
