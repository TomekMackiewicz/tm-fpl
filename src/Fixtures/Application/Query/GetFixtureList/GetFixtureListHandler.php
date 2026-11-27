<?php

declare(strict_types=1);

namespace Fantasy\Fixtures\Application\Query\GetFixtureList;

use Fantasy\Fixtures\Application\Dto\FixtureListItemDto;
use Fantasy\Fixtures\Application\Dto\PaginatedFixtureListDto;
use Fantasy\Fixtures\Domain\Repository\FixtureRepositoryInterface;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;

#[AsMessageHandler]
final readonly class GetFixtureListHandler
{
    public function __construct(
        private FixtureRepositoryInterface $repository,
    ) {
    }

    public function __invoke(GetFixtureListQuery $query): PaginatedFixtureListDto
    {
        $rows = $this->repository->getListForAdminPanel($query->page, $query->limit);
        $total = $this->repository->countForAdminPanel();

        $fixtures = array_map(fn (array $row): FixtureListItemDto => new FixtureListItemDto(
            id: $row['id'],
            gameweekId: $row['gameweek_id'],
            homeClub: $row['home_club'],
            awayClub: $row['away_club'],
            matchDate: new \DateTimeImmutable($row['match_date']),
            status: $row['status'],
            homeGoals: $row['home_goals'],
            awayGoals: $row['away_goals'],
        ), $rows);

        return new PaginatedFixtureListDto($fixtures, $total, $query->page, $query->limit);
    }
}
