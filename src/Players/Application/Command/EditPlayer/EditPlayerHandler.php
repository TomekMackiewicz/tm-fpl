<?php

declare(strict_types=1);

namespace Fantasy\Players\Application\Command\EditPlayer;

use Fantasy\Players\Domain\Aggregate\Player;
use Fantasy\Players\Domain\Exception\PlayerNotFoundException;
use Fantasy\Players\Domain\Repository\PlayerRepositoryInterface;
use Fantasy\Players\Domain\Specification\EditPlayerSpecificationChainInterface;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;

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
        $player = $this->playerRepository->get($command->id);

        if (!$player instanceof Player) {
            throw PlayerNotFoundException::forId($command->id);
        }

        $player->edit(
            $command->name,
            $command->position,
            $command->price,
            $command->availabilityStatus,
            $command->clubId,
        );

        $player->validateUpdate($this->specificationChain);

        $this->playerRepository->save($player);
    }
}
