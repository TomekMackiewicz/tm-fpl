<?php

declare(strict_types=1);

namespace Fantasy\Admin\Application\Command\CreateClub;

use Fantasy\Admin\Domain\Port\AdminFixtureProviderInterface;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;

#[AsMessageHandler]
final readonly class CreateClubHandler
{
    public function __construct(
        private AdminFixtureProviderInterface $clubAdapter,
    ) {
    }

    public function __invoke(CreateClubCommand $command): void
    {
        $this->clubAdapter->createClub($command->clubData);
    }
}
