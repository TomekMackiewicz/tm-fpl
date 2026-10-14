<?php

declare(strict_types=1);

namespace Fantasy\Fixtures\Application\Command\RegisterClub;

final readonly class RegisterClubCommand
{
    public function __construct(
        public string $fullName,
        public string $shortName,
    ) {
    }
}
