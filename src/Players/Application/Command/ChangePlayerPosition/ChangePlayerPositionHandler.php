<?php

declare(strict_types=1);

namespace Fantasy\Players\Application\Command\ChangePlayerPosition;

use Fantasy\Players\Domain\Aggregate\Player;
use Fantasy\Players\Domain\Exception\InvalidPlayerPositionException;
use Fantasy\Players\Domain\Exception\PlayerNotFoundException;
use Fantasy\Players\Domain\Repository\PlayerRepositoryInterface;
use Fantasy\Players\Domain\ValueObject\Position;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;

#[AsMessageHandler]
final readonly class ChangePlayerPositionHandler
{
    public function __construct(
        private PlayerRepositoryInterface $playerRepository,
    ) {
    }

    public function __invoke(ChangePlayerPositionCommand $command): void
    {
        $player = $this->playerRepository->get($command->playerId);

        if (!$player instanceof Player) {
            throw PlayerNotFoundException::forId($command->playerId);
        }

        try {
            $player->changePosition(Position::from($command->newPosition));
        } catch (\Throwable) {
            throw InvalidPlayerPositionException::invalidPosition();
        }

        $this->playerRepository->save($player);
    }
}
