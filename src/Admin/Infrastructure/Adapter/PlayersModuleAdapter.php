<?php

declare(strict_types=1);

namespace Fantasy\Admin\Infrastructure\Adapter;

use Fantasy\Admin\Domain\Dto\AdminPlayerDto;
use Fantasy\Admin\Domain\Port\AdminPlayerProviderInterface;
use Fantasy\Players\Application\Dto\PlayerListItemDto;
use Fantasy\Players\Application\Query\GetPlayerList\GetPlayerListQuery;
use Symfony\Component\Messenger\HandleTrait;
use Symfony\Component\Messenger\MessageBusInterface;

final class PlayersModuleAdapter implements AdminPlayerProviderInterface
{
    use HandleTrait;

    public function __construct(MessageBusInterface $queryBus)
    {
        $this->messageBus = $queryBus;
    }

    public function getAllPlayers(): array
    {
        /**
         * @var PlayerListItemDto[]
         */
        $players = $this->handle(new GetPlayerListQuery());

        return array_map(fn (PlayerListItemDto $player): AdminPlayerDto => new AdminPlayerDto(
            $player->id,
            $player->firstName,
            $player->lastName,
            $player->position,
            $player->priceInTenths,
            $player->availabilityStatus,
            $player->chanceOfPlaying,
        ), $players);
    }
}
