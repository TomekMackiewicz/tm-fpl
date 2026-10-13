<?php

declare(strict_types=1);

namespace Fantasy\Admin\Application\Command\CreatePlayer;

use Fantasy\Admin\Domain\Port\AdminPlayerProviderInterface;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;

#[AsMessageHandler]
final readonly class CreatePlayerHandler
{
    public function __construct(
        private AdminPlayerProviderInterface $playerAdapter,
    ) {
    }

    public function __invoke(CreatePlayerCommand $command): void
    {
        $this->playerAdapter->createPlayer($command->playerData);
    }
}
