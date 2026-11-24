<?php

declare(strict_types=1);

namespace Fantasy\Admin\Application\Command\DeleteClub;

use Fantasy\Admin\Domain\Port\AdminFixtureProviderInterface;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;

#[AsMessageHandler]
final readonly class DeleteClubHandler
{
    public function __construct(
        private AdminFixtureProviderInterface $clubAdapter,
    ) {
    }

    public function __invoke(DeleteClubCommand $command): void
    {
        $this->clubAdapter->deleteClub($command->id);
    }
}
