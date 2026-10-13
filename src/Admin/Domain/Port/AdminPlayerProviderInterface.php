<?php

declare(strict_types=1);

namespace Fantasy\Admin\Domain\Port;

use Fantasy\Admin\Domain\Dto\AdminPlayerDto;
use Fantasy\Admin\Domain\Dto\PaginatedAdminPlayerDto;

interface AdminPlayerProviderInterface
{
    public function getPlayerForAdminPanel(string $id): AdminPlayerDto;

    public function getListForAdminPanel(int $page, int $limit): PaginatedAdminPlayerDto;

    public function createPlayer(AdminPlayerDto $playerData): void;

    public function editPlayer(AdminPlayerDto $playerData): void;

    public function deletePlayer(string $id): void;
}
