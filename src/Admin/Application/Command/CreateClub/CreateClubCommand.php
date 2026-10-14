<?php

declare(strict_types=1);

namespace Fantasy\Admin\Application\Command\CreateClub;

use Fantasy\Admin\Domain\Dto\AdminClubDto;

final readonly class CreateClubCommand
{
    public function __construct(
        public AdminClubDto $clubData,
    ) {
    }
}
