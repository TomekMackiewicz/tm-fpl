<?php

declare(strict_types=1);

namespace Fantasy\Fixtures\Application\Query\GetFixtureList;

use Fantasy\Fixtures\Application\Dto\FixtureListItemDto;
use Fantasy\Fixtures\Application\Dto\PaginatedFixtureListDto;
use Fantasy\Fixtures\Domain\Repository\FixtureRepositoryInterface;
use Fantasy\Fixtures\Domain\ValueObject\FixtureStatus;
use Fantasy\Fixtures\Domain\ValueObject\Score;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;
use Symfony\Component\Uid\Uuid;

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
            id: Uuid::fromString($row['id']),
            gameweekId: Uuid::fromString($row['gameweek_id']),
            homeClubName: $row['home_club_name'],
            awayClubName: $row['away_club_name'],
            matchDate: new \DateTimeImmutable($row['match_date']),
            status: FixtureStatus::from($row['status']),
            score: Score::from($row['home_goals'], $row['away_goals']),
        ), $rows);

        return new PaginatedFixtureListDto($fixtures, $total, $query->page, $query->limit);
    }
}
