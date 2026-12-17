<?php

declare(strict_types=1);

namespace Fantasy\Fixtures\Application\Query\GetClubs;

use Fantasy\Fixtures\Application\Dto\ClubListItemDto;
use Fantasy\Fixtures\Domain\Aggregate\Club;
use Fantasy\Fixtures\Domain\Repository\ClubRepositoryInterface;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;
use Symfony\Component\Uid\Uuid;

#[AsMessageHandler]
final readonly class GetClubsHandler
{
    public function __construct(
        private ClubRepositoryInterface $repository,
    ) {
    }

    /**
     * @return array<ClubListItemDto>
     */
    public function __invoke(GetClubsQuery $query): array
    {
        $rows = $this->repository->getAll();

        return array_map(fn (Club $row): ClubListItemDto => new ClubListItemDto(
            id: Uuid::fromString($row->getID()->toString()),
            fullName: $row->getFullName(),
            shortName: $row->getShortName(),
        ), $rows);
    }
}
