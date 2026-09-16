<?php

declare(strict_types=1);

namespace Fantasy\Players\Application\Command\RegisterPlayer;

use Fantasy\Players\Domain\Aggregate\Player;
use Fantasy\Players\Domain\Repository\PlayerRepositoryInterface;
use Fantasy\Players\Domain\Specification\RegisterPlayerSpecificationChainInterface;
use Fantasy\Players\Domain\ValueObject\AvailabilityStatus;
use Fantasy\Players\Domain\ValueObject\PlayerName;
use Fantasy\Players\Domain\ValueObject\Position;
use Fantasy\Players\Domain\ValueObject\Price;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;

#[AsMessageHandler]
final readonly class RegisterPlayerHandler
{
    public function __construct(
        private PlayerRepositoryInterface $playerRepository,
        private RegisterPlayerSpecificationChainInterface $specificationChain,
    ) {
    }

    public function __invoke(RegisterPlayerCommand $command): void
    {
        $name = PlayerName::fromStrings($command->firstName, $command->lastName, $command->displayName);
        $position = Position::from($command->positionCode); // Throws 500
        $price = Price::fromFloat($command->initialPrice);
        $availabilityStatus = AvailabilityStatus::custom(
            $command->statusType,
            $command->chanceOfPlaying,
            $command->expectedReturnGW,
            $command->description,
        );

        $player = Player::register(
            $name,
            $position,
            $command->clubId,
            $price,
            $availabilityStatus,
        );

        $player->validateRegistration($this->specificationChain);

        $this->playerRepository->save($player);
    }
}
