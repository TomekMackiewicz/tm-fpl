<?php

declare(strict_types=1);

namespace Fantasy\Players\Application\Command\ChangePlayerClub;

use Fantasy\Players\Domain\Aggregate\Player;
use Fantasy\Players\Domain\Exception\PlayerNotFoundException;
use Fantasy\Players\Domain\Repository\PlayerRepositoryInterface;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;

#[AsMessageHandler]
final readonly class ChangePlayerClubHandler
{
    public function __construct(
        private PlayerRepositoryInterface $playerRepository,
    ) {
    }

    public function __invoke(ChangePlayerClubCommand $command): void
    {
        $player = $this->playerRepository->get($command->playerId);

        if (!$player instanceof Player) {
            throw PlayerNotFoundException::forId($command->playerId);
        }

        // TODO - check if club exists by id
        $player->transferToClub($command->newClub);

        $this->playerRepository->save($player);
    }
}
