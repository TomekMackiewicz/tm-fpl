<?php

declare(strict_types=1);

namespace Fantasy\Admin\Domain\Port;

use Fantasy\Admin\Domain\Dto\AdminClubDto;
use Fantasy\Admin\Domain\Dto\AdminFixtureDto;
use Fantasy\Admin\Domain\Dto\PaginatedAdminClubDto;
use Fantasy\Admin\Domain\Dto\PaginatedAdminFixtureDto;

interface AdminFixtureProviderInterface
{
    public function getClubForAdminPanel(string $id): AdminClubDto;

    public function getClubListForAdminPanel(int $page, int $limit): PaginatedAdminClubDto;

    public function getFixtureForAdminPanel(string $id): AdminFixtureDto;

    public function getFixturesListForAdminPanel(int $page, int $limit): PaginatedAdminFixtureDto;

    /**
     * @return array<AdminClubDto>
     */
    public function getAllClubs(): array;

    public function createClub(AdminClubDto $clubData): void;

    public function createFixture(AdminFixtureDto $clubData): void;

    public function editClub(AdminClubDto $clubData): void;

    public function editFixture(AdminFixtureDto $fixtureData): void;

    public function deleteClub(string $id): void;
}
