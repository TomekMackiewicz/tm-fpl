<?php

declare(strict_types=1);

namespace Fantasy\Players\Application\Query\GetPlayer;

use Fantasy\Players\Application\Dto\PlayerDto;
use Fantasy\Players\Domain\Aggregate\Player;
use Fantasy\Players\Domain\Exception\PlayerNotFoundException;
use Fantasy\Players\Domain\Repository\PlayerRepositoryInterface;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;
use Symfony\Component\Uid\Uuid;

#[AsMessageHandler]
final readonly class GetPlayerHandler
{
    public function __construct(
        private PlayerRepositoryInterface $repository,
    ) {
    }

    public function __invoke(GetPlayerQuery $query): PlayerDto
    {
        $id = Uuid::fromString($query->id);
        $player = $this->repository->get($id);

        if (!$player instanceof Player) {
            throw PlayerNotFoundException::forId($id);
        }

        return new PlayerDto(
            $player->getId()->toString(),
            $player->getName()->firstName(),
            $player->getName()->lastName(),
            $player->getPosition()->value,
            $player->getPrice()->inTenths(),
            $player->getAvailabilityStatus()->type(),
            $player->getAvailabilityStatus()->chance(),
            $player->getClubId(),
        );
    }
}
