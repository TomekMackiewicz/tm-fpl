<?php

declare(strict_types=1);

namespace Fantasy\Admin\Application\Command\EditClub;

use Fantasy\Admin\Domain\Dto\AdminClubDto;

final readonly class EditClubCommand
{
    public function __construct(
        public AdminClubDto $clubData,
    ) {
    }
}
