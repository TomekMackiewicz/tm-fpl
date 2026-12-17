<?php

declare(strict_types=1);

namespace Fantasy\Players\Application\Query\GetPlayer;

use Fantasy\Players\Application\Dto\PlayerDto;
use Fantasy\Players\Domain\Aggregate\Player;
use Fantasy\Players\Domain\Exception\PlayerNotFoundException;
use Fantasy\Players\Domain\Repository\PlayerRepositoryInterface;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;

#[AsMessageHandler]
final readonly class GetPlayerHandler
{
    public function __construct(
        private PlayerRepositoryInterface $repository,
    ) {
    }

    public function __invoke(GetPlayerQuery $query): PlayerDto
    {
        $player = $this->repository->get($query->id);

        if (!$player instanceof Player) {
            throw PlayerNotFoundException::forId($query->id);
        }

        return new PlayerDto(
            $player->getId(),
            $player->getName(),
            $player->getPosition(),
            $player->getPrice(),
            $player->getAvailabilityStatus(),
            $player->getClubId(),
        );
    }
}
