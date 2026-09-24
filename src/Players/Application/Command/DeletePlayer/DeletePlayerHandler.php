<?php

declare(strict_types=1);

namespace Fantasy\Players\Application\Command\DeletePlayer;

use Fantasy\Players\Domain\Aggregate\Player;
use Fantasy\Players\Domain\Exception\PlayerNotFoundException;
use Fantasy\Players\Domain\Repository\PlayerRepositoryInterface;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;

#[AsMessageHandler]
final readonly class DeletePlayerHandler
{
    public function __construct(
        private PlayerRepositoryInterface $playerRepository,
    ) {
    }

    public function __invoke(DeletePlayerCommand $command): void
    {
        $player = $this->playerRepository->get($command->playerId);

        if (!$player instanceof Player) {
            throw PlayerNotFoundException::forId($command->playerId);
        }

        $player->delete($command->playerId);

        $this->playerRepository->delete($player);
    }
}
