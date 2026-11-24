<?php

declare(strict_types=1);

namespace Fantasy\Admin\Application\Command\EditClub;

use Fantasy\Admin\Domain\Port\AdminFixtureProviderInterface;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;

#[AsMessageHandler]
final readonly class EditClubHandler
{
    public function __construct(
        private AdminFixtureProviderInterface $clubAdapter,
    ) {
    }

    public function __invoke(EditClubCommand $command): void
    {
        $this->clubAdapter->editClub($command->clubData);
    }
}
