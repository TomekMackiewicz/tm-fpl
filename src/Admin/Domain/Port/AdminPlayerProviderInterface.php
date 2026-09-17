<?php

declare(strict_types=1);

namespace Fantasy\Admin\Domain\Port;

use Fantasy\Admin\Domain\Dto\PaginatedAdminPlayerDto;

interface AdminPlayerProviderInterface
{
    public function getListForAdminPanel(int $page, int $limit): PaginatedAdminPlayerDto;
}
