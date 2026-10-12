<?php

declare(strict_types=1);

namespace Fantasy\Admin\Application\Command\DeletePlayer;

use Fantasy\Admin\Domain\Port\AdminPlayerProviderInterface;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;

#[AsMessageHandler]
final readonly class DeletePlayerHandler
{
    public function __construct(
        private AdminPlayerProviderInterface $playerAdapter,
    ) {
    }

    public function __invoke(DeletePlayerCommand $command): void
    {
        $this->playerAdapter->deletePlayer($command->id);
    }
}
