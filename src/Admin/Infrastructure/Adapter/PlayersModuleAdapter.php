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
use Fantasy\Players\Domain\ValueObject\AvailabilityStatus;
use Fantasy\Players\Domain\ValueObject\PlayerName;
use Fantasy\Players\Domain\ValueObject\Position;
use Fantasy\Players\Domain\ValueObject\Price;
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
        $playerDto = $this->handle(new GetPlayerQuery(Uuid::fromString($id)));

        return new AdminPlayerDto(
            id: $playerDto->id->toString(),
            firstName: $playerDto->name->firstName(),
            lastName: $playerDto->name->lastName(),
            position: $playerDto->position->value,
            priceInTenths: $playerDto->price->inTenths(),
            availabilityStatus: $playerDto->availabilityStatus->type(),
            chanceOfPlaying: $playerDto->availabilityStatus->chance(),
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
            id: $player->id->toString(),
            firstName: $player->name->firstName(),
            lastName: $player->name->lastName(),
            position: $player->position->value,
            priceInTenths: $player->price->inTenths(),
            availabilityStatus: $player->availabilityStatus->type(),
            chanceOfPlaying: $player->availabilityStatus->chance(),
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
            name: PlayerName::fromStrings($playerData->firstName, $playerData->lastName),
            position: Position::from($playerData->position),
            initialPrice: Price::fromInt($playerData->priceInTenths),
            availabilityStatus: AvailabilityStatus::custom(
                $playerData->availabilityStatus,
                $playerData->chanceOfPlaying,
            ),
            clubId: null !== $playerData->clubId ? Uuid::fromString($playerData->clubId) : null,
        ));
    }

    public function editPlayer(AdminPlayerDto $playerData): void
    {
        $this->commandBus->dispatch(new EditPlayerCommand(
            id: Uuid::fromString($playerData->id),
            name: PlayerName::fromStrings($playerData->firstName, $playerData->lastName),
            position: Position::from($playerData->position),
            price: Price::fromInt($playerData->priceInTenths),
            availabilityStatus: AvailabilityStatus::custom(
                $playerData->availabilityStatus,
                $playerData->chanceOfPlaying,
            ),
            clubId: null !== $playerData->clubId ? Uuid::fromString($playerData->clubId) : null,
        ));
    }

    public function deletePlayer(string $id): void
    {
        $this->commandBus->dispatch(new DeletePlayerCommand(
            Uuid::fromString($id),
        ));
    }
}
