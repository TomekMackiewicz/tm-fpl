<?php

declare(strict_types=1);

namespace Fantasy\Players\Application\Command\UpdatePlayerAvailabilityStatus;

use Fantasy\Players\Domain\Aggregate\Player;
use Fantasy\Players\Domain\Exception\PlayerNotFoundException;
use Fantasy\Players\Domain\Repository\PlayerRepositoryInterface;
use Fantasy\Players\Domain\Specification\ChanceOfPlayingWithinAllowedPercentagesSpecification;
use Fantasy\Players\Domain\Specification\StatusTypeSpecification;
use Fantasy\Players\Domain\ValueObject\AvailabilityStatus;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;

#[AsMessageHandler]
final readonly class UpdatePlayerAvailabilityStatusHandler
{
    public function __construct(
        private PlayerRepositoryInterface $playerRepository,
        private ChanceOfPlayingWithinAllowedPercentagesSpecification $chanceOfPlayingSpecification,
        private StatusTypeSpecification $statusTypeSpecification,
    ) {
    }

    public function __invoke(UpdatePlayerAvailabilityStatusCommand $command): void
    {
        $player = $this->playerRepository->get($command->playerId);

        if (!$player instanceof Player) {
            throw PlayerNotFoundException::forId($command->playerId);
        }

        $player->updatePlayerAvailabilityStatus(
            AvailabilityStatus::custom(
                $command->statusType,
                $command->chanceOfPlaying,
                $command->expectedReturnGW,
                $command->description,
            )
        );

        $player->validatePlayerAvailabilityStatus(
            $this->statusTypeSpecification,
            $this->chanceOfPlayingSpecification,
        );

        $this->playerRepository->save($player);
    }
}
