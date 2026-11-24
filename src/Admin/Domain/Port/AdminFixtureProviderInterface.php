<?php

declare(strict_types=1);

namespace Fantasy\Admin\Domain\Port;

use Fantasy\Admin\Domain\Dto\AdminClubDto;
use Fantasy\Admin\Domain\Dto\PaginatedAdminClubDto;

interface AdminFixtureProviderInterface
{
    public function getClubForAdminPanel(string $id): AdminClubDto;

    public function getListForAdminPanel(int $page, int $limit): PaginatedAdminClubDto;

    /**
     * @return array<AdminClubDto>
     */
    public function getAllClubs(): array;

    public function createClub(AdminClubDto $clubData): void;

    public function editClub(AdminClubDto $clubData): void;

    public function deleteClub(string $id): void;
}
