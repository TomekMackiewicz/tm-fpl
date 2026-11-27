<?php

declare(strict_types=1);

namespace Fantasy\Fixtures\Domain\Repository;

use Fantasy\Fixtures\Domain\Aggregate\Fixture;

interface FixtureRepositoryInterface
{
    /**
     * @return array<int, array{
     *  id: string,
     *  gameweek_id: string,
     *  home_club: string,
     *  away_club: string,
     *  match_date: string,
     *  status: string,
     *  home_goals: int,
     *  away_goals: int
     * }>
     */
    public function getListForAdminPanel(int $page, int $limit): array;

    public function countForAdminPanel(): int;

    public function save(Fixture $fixture): void;
}
