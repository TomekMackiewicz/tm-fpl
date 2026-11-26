<?php

declare(strict_types=1);

namespace Fantasy\Fixtures\Domain\Repository;

interface FixtureRepositoryInterface
{
    /**
     * @return array<int, array{
     *  id: string,
     *  gameweek_id: string,
     *  home_club_id: string,
     *  away_club_id: string,
     *  match_date: \DateTimeImmutable,
     *  status: string,
     *  home_goals: int,
     *  away_goals: int
     * }>
     */
    public function getListForAdminPanel(int $page, int $limit): array;

    public function countForAdminPanel(): int;
}
