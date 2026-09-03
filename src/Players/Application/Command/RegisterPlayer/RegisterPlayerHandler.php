<?php

declare(strict_types=1);

namespace Fantasy\Players\Application\Command\RegisterPlayer;

use Fantasy\Players\Domain\Aggregate\Player;
use Fantasy\Players\Domain\Exception\DuplicatePlayerException;
use Fantasy\Players\Domain\Repository\PlayerRepositoryInterface;
use Fantasy\Players\Domain\Specification\PlayerIsUniqueSpecificationInterface; // todo dodać do chaina
use Fantasy\Players\Domain\Specification\RegisterPlayerSpecificationChain;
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
        private PlayerIsUniqueSpecificationInterface $uniquenessSpecification, // todo dodać do chaina
        private RegisterPlayerSpecificationChain $specificationChain,
    ) {
    }

    public function __invoke(RegisterPlayerCommand $command): void
    {
        $name = PlayerName::fromStrings($command->firstName, $command->lastName, $command->displayName);
        $position = Position::from($command->positionCode);
        $price = Price::fromFloat($command->initialPrice);
        $availabilityStatus = AvailabilityStatus::custom($command->availabilityStatus, $command->chanceOfPlaying);

        // todo dodać do chaina
        if (!$this->uniquenessSpecification->isSatisfiedBy($name, $command->clubId->toRfc4122())) {
            throw DuplicatePlayerException::forPlayer($name, $command->clubId->toRfc4122());
        }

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
