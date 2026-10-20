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
use Symfony\Component\Uid\Uuid;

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
        $price = Price::fromInt($command->initialPrice);
        $availabilityStatus = AvailabilityStatus::custom(
            $command->statusType,
            $command->chanceOfPlaying,
            $command->expectedReturnGW,
            $command->description,
        );
        $clubId = null !== $command->clubId ? Uuid::fromString($command->clubId) : null;

        $player = Player::register(
            $name,
            $position,
            $price,
            $availabilityStatus,
            $clubId,
        );

        $player->validateRegistration($this->specificationChain);

        $this->playerRepository->save($player);
    }
}
