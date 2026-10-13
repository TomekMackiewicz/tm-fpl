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
            $playerDto->id,
            $playerDto->firstName,
            $playerDto->lastName,
            $playerDto->position,
            $playerDto->priceInTenths,
            $playerDto->availabilityStatus,
            $playerDto->chanceOfPlaying,
        );
    }

    public function getListForAdminPanel(int $page, int $limit): PaginatedAdminPlayerDto
    {
        /** @var PaginatedPlayerListDto $paginatedPlayerListDto */
        $paginatedPlayerListDto = $this->handle(new GetPlayerListQuery(
            page: max(1, $page),
            limit: $limit,
        ));

        $players = array_map(fn (PlayerListItemDto $player): AdminPlayerDto => new AdminPlayerDto(
            $player->id,
            $player->firstName,
            $player->lastName,
            $player->position,
            $player->priceInTenths,
            $player->availabilityStatus,
            $player->chanceOfPlaying,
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
            $playerData->firstName,
            $playerData->lastName,
            $playerData->position,
            $playerData->priceInTenths,
            $playerData->availabilityStatus,
            $playerData->chanceOfPlaying,
        ));
    }

    public function editPlayer(AdminPlayerDto $playerData): void
    {
        $this->commandBus->dispatch(new EditPlayerCommand(
            $playerData->id,
            $playerData->firstName,
            $playerData->lastName,
            $playerData->position,
            $playerData->priceInTenths,
            $playerData->availabilityStatus,
            $playerData->chanceOfPlaying,
        ));
    }

    public function deletePlayer(string $id): void
    {
        $this->commandBus->dispatch(new DeletePlayerCommand(
            Uuid::fromString($id),
        ));
    }
}
