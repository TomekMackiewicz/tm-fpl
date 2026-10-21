<?php

declare(strict_types=1);

namespace Fantasy\Players\Application\Query\GetPlayerList;

use Fantasy\Players\Application\Dto\PaginatedPlayerListDto;
use Fantasy\Players\Application\Dto\PlayerListItemDto;
use Fantasy\Players\Domain\Repository\PlayerRepositoryInterface;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;

#[AsMessageHandler]
final readonly class GetPlayerListHandler
{
    public function __construct(
        private PlayerRepositoryInterface $repository,
    ) {
    }

    public function __invoke(GetPlayerListQuery $query): PaginatedPlayerListDto
    {
        $rows = $this->repository->getListForAdminPanel($query->page, $query->limit, $query->filters);
        $total = $this->repository->countForAdminPanel($query->filters);

        $players = array_map(fn (array $row): PlayerListItemDto => new PlayerListItemDto(
            id: $row['id'],
            firstName: $row['first_name'],
            lastName: $row['last_name'],
            position: $row['position'],
            priceInTenths: $row['price_in_tenths'],
            availabilityStatus: $row['availability_status'],
            chanceOfPlaying: $row['chance_of_playing'],
            clubName: $row['full_name'],
        ), $rows);

        return new PaginatedPlayerListDto($players, $total, $query->page, $query->limit);
    }
}
