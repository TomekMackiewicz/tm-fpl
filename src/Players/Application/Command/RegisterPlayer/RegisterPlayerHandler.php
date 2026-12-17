<?php

declare(strict_types=1);

namespace Fantasy\Players\Application\Command\RegisterPlayer;

use Fantasy\Players\Domain\Aggregate\Player;
use Fantasy\Players\Domain\Repository\PlayerRepositoryInterface;
use Fantasy\Players\Domain\Specification\RegisterPlayerSpecificationChainInterface;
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
        $player = Player::register(
            $command->name,
            $command->position,
            $command->initialPrice,
            $command->availabilityStatus,
            $command->clubId,
        );

        $player->validateRegistration($this->specificationChain);

        $this->playerRepository->save($player);
    }
}
