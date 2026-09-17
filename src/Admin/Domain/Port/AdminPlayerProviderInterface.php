<?php

declare(strict_types=1);

namespace Fantasy\Admin\Domain\Port;

use Fantasy\Admin\Domain\Dto\AdminPlayerDto;

interface AdminPlayerProviderInterface
{
    /** @return AdminPlayerDto[] */
    public function getAllPlayers(): array;
}
