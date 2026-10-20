<?php

declare(strict_types=1);

namespace Fantasy\Players\Application\Command\EditPlayer;

use Fantasy\Players\Domain\Aggregate\Player;
use Fantasy\Players\Domain\Exception\PlayerNotFoundException;
use Fantasy\Players\Domain\Repository\PlayerRepositoryInterface;
use Fantasy\Players\Domain\Specification\EditPlayerSpecificationChainInterface;
use Fantasy\Players\Domain\ValueObject\AvailabilityStatus;
use Fantasy\Players\Domain\ValueObject\PlayerName;
use Fantasy\Players\Domain\ValueObject\Position;
use Fantasy\Players\Domain\ValueObject\Price;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;
use Symfony\Component\Uid\Uuid;

#[AsMessageHandler]
final readonly class EditPlayerHandler
{
    public function __construct(
        private PlayerRepositoryInterface $playerRepository,
        private EditPlayerSpecificationChainInterface $specificationChain,
    ) {
    }

    public function __invoke(EditPlayerCommand $command): void
    {
        $id = Uuid::fromString($command->id);
        $player = $this->playerRepository->get($id);

        if (!$player instanceof Player) {
            throw PlayerNotFoundException::forId($id);
        }

        $name = PlayerName::fromStrings($command->firstName, $command->lastName);
        $position = Position::from($command->position);
        $price = Price::fromInt($command->priceInTenths);
        $availabilityStatus = AvailabilityStatus::custom(
            $command->availabilityStatus,
            $command->chanceOfPlaying,
        );
        $clubId = null !== $command->clubId ? Uuid::fromString($command->clubId) : null;

        $player->edit(
            $name,
            $position,
            $price,
            $availabilityStatus,
            $clubId,
        );

        $player->validateUpdate($this->specificationChain);

        $this->playerRepository->save($player);
    }
}
