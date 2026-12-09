<?php

declare(strict_types=1);

namespace Fantasy\Admin\Application\Command\EditFixture;

use Fantasy\Admin\Domain\Port\AdminFixtureProviderInterface;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;

#[AsMessageHandler]
final readonly class EditFixtureHandler
{
    public function __construct(
        private AdminFixtureProviderInterface $fixtureAdapter,
    ) {
    }

    public function __invoke(EditFixtureCommand $command): void
    {
        $this->fixtureAdapter->editFixture($command->fixtureData);
    }
}
