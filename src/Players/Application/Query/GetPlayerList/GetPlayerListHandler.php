<?php

declare(strict_types=1);

namespace Fantasy\Players\Application\Query\GetPlayerList;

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

    /**
     * @return PlayerListItemDto[]
     */
    public function __invoke(GetPlayerListQuery $query): array
    {
        $rows = $this->repository->getAllForAdminPanel();

        return array_map(fn (array $row): PlayerListItemDto => new PlayerListItemDto(
            id: $row['id'],
            firstName: $row['first_name'],
            lastName: $row['last_name'],
            position: $row['position'],
            priceInTenths: $row['price_in_tenths'],
            availabilityStatus: $row['availability_status'],
            chanceOfPlaying: $row['chance_of_playing'],
        ), $rows);
    }
}
