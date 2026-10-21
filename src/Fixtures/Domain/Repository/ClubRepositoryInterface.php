<?php

declare(strict_types=1);

namespace Fantasy\Fixtures\Domain\Repository;

use Fantasy\Fixtures\Domain\Aggregate\Club;
use Fantasy\Fixtures\Domain\Exception\ClubNotFoundException;
use Symfony\Component\Uid\Uuid;

interface ClubRepositoryInterface
{
    /**
     * @throws ClubNotFoundException
     */
    public function get(Uuid $id): ?Club;

    /**
     * @return array<Club>
     */
    public function getAll(): array;

    /**
     * @return array<int, array{
     *  id: string,
     *  full_name: string,
     *  short_name: string,
     * }>
     */
    public function getListForAdminPanel(int $page, int $limit): array;

    public function countForAdminPanel(): int;

    public function save(Club $club): void;

    public function delete(Club $club): void;
}
