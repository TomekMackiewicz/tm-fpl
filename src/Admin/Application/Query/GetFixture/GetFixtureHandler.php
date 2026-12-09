<?php

declare(strict_types=1);

namespace Fantasy\Admin\Application\Query\GetFixture;

use Fantasy\Admin\Domain\Dto\AdminFixtureDto;
use Fantasy\Admin\Domain\Port\AdminFixtureProviderInterface;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;

#[AsMessageHandler]
final readonly class GetFixtureHandler
{
    public function __construct(
        private AdminFixtureProviderInterface $fixtureProvider,
    ) {
    }

    public function __invoke(GetFixtureQuery $query): AdminFixtureDto
    {
        return $this->fixtureProvider->getFixtureForAdminPanel($query->id);
    }
}
