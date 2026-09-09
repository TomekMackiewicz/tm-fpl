<?php

declare(strict_types=1);

namespace Fantasy\Players\Application\Command\UpdatePlayerPrice;

use Fantasy\Players\Domain\Aggregate\Player;
use Fantasy\Players\Domain\Exception\PlayerNotFoundException;
use Fantasy\Players\Domain\Repository\PlayerRepositoryInterface;
use Fantasy\Players\Domain\Specification\PriceRangeSpecification;
use Fantasy\Players\Domain\ValueObject\Price;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;

#[AsMessageHandler]
final readonly class UpdatePlayerPriceHandler
{
    public function __construct(
        private PlayerRepositoryInterface $playerRepository,
        private PriceRangeSpecification $specification,
    ) {
    }

    public function __invoke(UpdatePlayerPriceCommand $command): void
    {
        $newPrice = Price::fromFloat($command->newPrice);
        $player = $this->playerRepository->get($command->playerId);

        if (!$player instanceof Player) {
            throw PlayerNotFoundException::forId($command->playerId);
        }

        $player->updatePrice($newPrice);

        $player->validateUpdatePrice($this->specification);

        $this->playerRepository->save($player);
    }
}
