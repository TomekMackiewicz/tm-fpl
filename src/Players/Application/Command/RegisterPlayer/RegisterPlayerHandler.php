<?php

declare(strict_types=1);

namespace Fpl\Players\Application\Command\RegisterPlayer;

use Fpl\Players\Domain\Aggregate\Player;
use Fpl\Players\Domain\Exception\DuplicatePlayerException;
use Fpl\Players\Domain\Repository\PlayerRepositoryInterface;
use Fpl\Players\Domain\Specification\PlayerIsUniqueSpecificationInterface;
use Fpl\Players\Domain\ValueObject\AvailabilityStatus;
use Fpl\Players\Domain\ValueObject\PlayerName;
use Fpl\Players\Domain\ValueObject\Position;
use Fpl\Players\Domain\ValueObject\Price;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;

#[AsMessageHandler]
final readonly class RegisterPlayerHandler
{
    public function __construct(
        private PlayerRepositoryInterface $playerRepository,
        private PlayerIsUniqueSpecificationInterface $uniquenessSpecification,
    ) {
    }

    public function __invoke(RegisterPlayerCommand $command): void
    {
        // 1. Budujemy obiekty wartości (w nich dzieje się podstawowa walidacja typów)
        $name = PlayerName::fromStrings($command->firstName, $command->lastName, $command->displayName);
        $position = Position::from($command->positionCode);
        $price = Price::fromFloat($command->initialPrice);
        $availabilityStatus = AvailabilityStatus::available(); // TODO - add custom at the beginning?
        // $playerId = Uuid::fromString($command->id);

        // 2. Weryfikujemy biznesowy niezmiennik między-agregatowy przy użyciu Specyfikacji
        if (!$this->uniquenessSpecification->isSatisfiedBy($name, $command->clubId->toRfc4122())) {
            throw DuplicatePlayerException::forPlayer($name, $command->clubId->toRfc4122());
        }

        // 3. Tworzymy czysty, bezpieczny Agregat
        $player = Player::register(
            // $playerId,
            $name,
            $position,
            $command->clubId,
            $price,
            $availabilityStatus,
        );

        // 4. Zapisujemy w bazie (wewnątrz metody save zostaną też pobrane i opublikowane eventy)
        $this->playerRepository->save($player);
    }
}
