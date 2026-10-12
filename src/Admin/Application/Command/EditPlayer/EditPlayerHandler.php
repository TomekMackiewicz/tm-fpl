<?php

declare(strict_types=1);

namespace Fantasy\Admin\Application\Command\EditPlayer;

use Fantasy\Admin\Domain\Port\AdminPlayerProviderInterface;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;

#[AsMessageHandler]
final readonly class EditPlayerHandler
{
    public function __construct(
        private AdminPlayerProviderInterface $playerAdapter,
    ) {
    }

    public function __invoke(EditPlayerCommand $command): void
    {
        $this->playerAdapter->editPlayer($command->playerData);
    }
}
