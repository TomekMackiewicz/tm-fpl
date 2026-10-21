<?php

declare(strict_types=1);

namespace Fantasy\Admin\Infrastructure\Adapter;

use Fantasy\Admin\Domain\Dto\AdminPlayerDto;
use Fantasy\Admin\Domain\Dto\PaginatedAdminPlayerDto;
use Fantasy\Admin\Domain\Port\AdminPlayerProviderInterface;
use Fantasy\Players\Application\Command\DeletePlayer\DeletePlayerCommand;
use Fantasy\Players\Application\Command\EditPlayer\EditPlayerCommand;
use Fantasy\Players\Application\Command\RegisterPlayer\RegisterPlayerCommand;
use Fantasy\Players\Application\Dto\PaginatedPlayerListDto;
use Fantasy\Players\Application\Dto\PlayerDto;
use Fantasy\Players\Application\Dto\PlayerListItemDto;
use Fantasy\Players\Application\Query\GetPlayer\GetPlayerQuery;
use Fantasy\Players\Application\Query\GetPlayerList\GetPlayerListQuery;
use Symfony\Component\Messenger\HandleTrait;
use Symfony\Component\Messenger\MessageBusInterface;
use Symfony\Component\Uid\Uuid;

final class PlayersModuleAdapter implements AdminPlayerProviderInterface
{
    use HandleTrait;

    public function __construct(
        private readonly MessageBusInterface $commandBus,
        private readonly MessageBusInterface $queryBus,
    ) {
        $this->messageBus = $queryBus;
    }

    public function getPlayerForAdminPanel(string $id): AdminPlayerDto
    {
        /** @var PlayerDto $playerDto */
        $playerDto = $this->handle(new GetPlayerQuery($id));

        return new AdminPlayerDto(
            id: $playerDto->id,
            firstName: $playerDto->firstName,
            lastName: $playerDto->lastName,
            position: $playerDto->position,
            priceInTenths: $playerDto->priceInTenths,
            availabilityStatus: $playerDto->availabilityStatus,
            chanceOfPlaying: $playerDto->chanceOfPlaying,
            clubId: $playerDto->clubId?->toString(),
        );
    }

    /**
     * @param array<string, int|string|null> $filters
     */
    public function getListForAdminPanel(int $page, int $limit, array $filters): PaginatedAdminPlayerDto
    {
        /** @var PaginatedPlayerListDto $paginatedPlayerListDto */
        $paginatedPlayerListDto = $this->handle(new GetPlayerListQuery(
            page: max(1, $page),
            limit: $limit,
            filters: $filters,
        ));

        $players = array_map(fn (PlayerListItemDto $player): AdminPlayerDto => new AdminPlayerDto(
            id: $player->id,
            firstName: $player->firstName,
            lastName: $player->lastName,
            position: $player->position,
            priceInTenths: $player->priceInTenths,
            availabilityStatus: $player->availabilityStatus,
            chanceOfPlaying: $player->chanceOfPlaying,
            clubName: $player->clubName,
        ), $paginatedPlayerListDto->players);

        return new PaginatedAdminPlayerDto(
            $players,
            $paginatedPlayerListDto->totalItems,
            $paginatedPlayerListDto->currentPage,
            $paginatedPlayerListDto->limit,
        );
    }

    public function createPlayer(AdminPlayerDto $playerData): void
    {
        $this->commandBus->dispatch(new RegisterPlayerCommand(
            firstName: $playerData->firstName,
            lastName: $playerData->lastName,
            positionCode: $playerData->position,
            initialPrice: $playerData->priceInTenths,
            statusType: $playerData->availabilityStatus,
            chanceOfPlaying: $playerData->chanceOfPlaying,
            clubId: $playerData->clubId,
        ));
    }

    public function editPlayer(AdminPlayerDto $playerData): void
    {
        $this->commandBus->dispatch(new EditPlayerCommand(
            id: $playerData->id,
            firstName: $playerData->firstName,
            lastName: $playerData->lastName,
            position: $playerData->position,
            priceInTenths: $playerData->priceInTenths,
            availabilityStatus: $playerData->availabilityStatus,
            chanceOfPlaying: $playerData->chanceOfPlaying,
            clubId: $playerData->clubId,
        ));
    }

    public function deletePlayer(string $id): void
    {
        $this->commandBus->dispatch(new DeletePlayerCommand(
            Uuid::fromString($id),
        ));
    }
}
