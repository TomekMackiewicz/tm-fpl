<?php

declare(strict_types=1);

namespace Fantasy\Fixtures\Application\Query\GetClubList;

use Fantasy\Fixtures\Application\Dto\ClubListItemDto;
use Fantasy\Fixtures\Application\Dto\PaginatedClubListDto;
use Fantasy\Fixtures\Domain\Repository\ClubRepositoryInterface;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;
use Symfony\Component\Uid\Uuid;

#[AsMessageHandler]
final readonly class GetClubListHandler
{
    public function __construct(
        private ClubRepositoryInterface $repository,
    ) {
    }

    public function __invoke(GetClubListQuery $query): PaginatedClubListDto
    {
        $rows = $this->repository->getListForAdminPanel($query->page, $query->limit);
        $total = $this->repository->countForAdminPanel();

        $clubs = array_map(fn (array $row): ClubListItemDto => new ClubListItemDto(
            id: Uuid::fromString($row['id']),
            fullName: $row['full_name'],
            shortName: $row['short_name'],
        ), $rows);

        return new PaginatedClubListDto($clubs, $total, $query->page, $query->limit);
    }
}
