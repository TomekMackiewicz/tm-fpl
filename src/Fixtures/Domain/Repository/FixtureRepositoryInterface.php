<?php

declare(strict_types=1);

namespace Fantasy\Fixtures\Domain\Repository;

use Fantasy\Fixtures\Domain\Aggregate\Fixture;
use Fantasy\Fixtures\Domain\Exception\FixtureNotFoundException;
use Symfony\Component\Uid\Uuid;

interface FixtureRepositoryInterface
{
    /**
     * @throws FixtureNotFoundException
     */
    public function get(Uuid $id): ?Fixture;

    /**
     * @return array<int, array{
     *  id: string,
     *  gameweek_id: string,
     *  home_club_name: string,
     *  away_club_name: string,
     *  match_date: string,
     *  status: string,
     *  home_goals: int,
     *  away_goals: int
     * }>
     */
    public function getListForAdminPanel(int $page, int $limit): array;

    public function countForAdminPanel(): int;

    public function save(Fixture $fixture): void;

    /**
     * @return Fixture[]
     */
    public function findScheduledFixturesToStart(\DateTimeImmutable $now): array;

    /**
     * @return Fixture[]
     */
    public function findLiveFixturesToFinish(\DateTimeImmutable $threshold): array;
}
