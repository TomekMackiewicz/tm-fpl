<?php

declare(strict_types=1);

namespace Fantasy\Admin\Application\Command\CreateFixture;

use Fantasy\Admin\Domain\Port\AdminFixtureProviderInterface;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;

#[AsMessageHandler]
final readonly class CreateFixtureHandler
{
    public function __construct(
        private AdminFixtureProviderInterface $fixtureAdapter,
    ) {
    }

    public function __invoke(CreateFixtureCommand $command): void
    {
        $this->fixtureAdapter->createFixture($command->fixtureData);
    }
}
