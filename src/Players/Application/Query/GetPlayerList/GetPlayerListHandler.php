<?php

declare(strict_types=1);

namespace Fantasy\Players\Application\Query\GetPlayerList;

use Fantasy\Players\Application\Dto\PaginatedPlayerListDto;
use Fantasy\Players\Application\Dto\PlayerListItemDto;
use Fantasy\Players\Domain\Repository\PlayerRepositoryInterface;
use Fantasy\Players\Domain\ValueObject\AvailabilityStatus;
use Fantasy\Players\Domain\ValueObject\PlayerName;
use Fantasy\Players\Domain\ValueObject\Position;
use Fantasy\Players\Domain\ValueObject\Price;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;
use Symfony\Component\Uid\Uuid;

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
            id: Uuid::fromString($row['id']),
            name: PlayerName::fromStrings($row['first_name'], $row['last_name']),
            position: Position::from($row['position']),
            price: Price::fromInt($row['price_in_tenths']),
            availabilityStatus: AvailabilityStatus::custom(
                $row['availability_status'],
                $row['chance_of_playing'],
            ),
            clubName: $row['full_name'],
        ), $rows);

        return new PaginatedPlayerListDto($players, $total, $query->page, $query->limit);
    }
}
